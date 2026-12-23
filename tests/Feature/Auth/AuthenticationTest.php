<?php

namespace Tests\Feature\Auth;

use App\Enums\UserStatus;
use App\Models\AuditLog;
use App\Models\PasswordRecoveryRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function createUserWithRole(string $roleName, array $attributes = []): User
    {
        $factory = match ($roleName) {
            'student' => User::factory()->student(),
            'parent' => User::factory()->parentAccount(),
            default => User::factory(),
        };

        $user = $factory->create($attributes);
        $user->roles()->attach(Role::where('name', $roleName)->value('id'));

        return $user;
    }

    public function test_username_login_works_without_email_using_sanctum_spa_cookie_without_exposing_token(): void
    {
        $student = $this->createUserWithRole('student', [
            'username' => 'student_no_email',
            'email' => null,
            'password' => 'SecretPass123',
        ]);

        $response = $this->withHeaders(['Origin' => config('app.url')])
            ->postJson('/api/v1/auth/login', [
                'username' => '  STUDENT_NO_EMAIL ',
                'password' => 'SecretPass123',
                'token' => true, // Stateful SPA requests must never receive a raw token.
            ]);

        $response->assertOk()
            ->assertJsonPath('data.user.id', $student->id)
            ->assertJsonPath('data.user.username', 'student_no_email')
            ->assertJsonPath('data.user.email', null)
            ->assertJsonPath('data.user.role', 'student')
            ->assertJsonMissingPath('data.token');

        $this->assertAuthenticatedAs($student, 'web');

        $this->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.user.username', 'student_no_email');
    }

    public function test_sanctum_bearer_token_login_logout_and_expiration(): void
    {
        $admin = $this->createUserWithRole('admin', [
            'username' => 'admin_api',
            'password' => 'AdminPass123',
        ]);

        $login = $this->postJson('/api/v1/auth/login', [
            'username' => 'admin_api',
            'password' => 'AdminPass123',
            'token' => true,
            'device_name' => 'flutter-test',
        ]);

        $login->assertOk()
            ->assertJsonStructure(['data' => ['user', 'token', 'token_type', 'expires_at']]);

        $token = $login->json('data.token');

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.user.username', 'admin_api');

        $this->withToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertOk();

        // Reset auth state in the test container and confirm token was revoked in DB.
        $this->app['auth']->forgetGuards();
        $this->assertDatabaseCount('personal_access_tokens', 0);

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertUnauthorized();
    }

    public function test_expired_sanctum_token_is_rejected(): void
    {
        $user = $this->createUserWithRole('student');
        $newToken = $user->createToken('expired-device', ['*'], now()->subMinute());

        $this->withToken($newToken->plainTextToken)
            ->getJson('/api/v1/auth/me')
            ->assertUnauthorized();
    }

    public function test_invalid_credentials_do_not_enumerate_accounts(): void
    {
        $this->createUserWithRole('student', [
            'username' => 'real_student',
            'password' => 'ValidPass123',
        ]);

        $unknown = $this->postJson('/api/v1/auth/login', [
            'username' => 'missing_user',
            'password' => 'ValidPass123',
        ]);

        $wrongPass = $this->postJson('/api/v1/auth/login', [
            'username' => 'real_student',
            'password' => 'WrongPass123',
        ]);

        $unknown->assertUnauthorized();
        $wrongPass->assertUnauthorized();
        $this->assertSame($unknown->json('message'), $wrongPass->json('message'));
        $this->assertSame($unknown->json('code'), $wrongPass->json('code'));
    }

    public function test_suspended_and_disabled_accounts_cannot_login_or_use_existing_tokens(): void
    {
        $suspended = $this->createUserWithRole('student', [
            'username' => 'suspended_user',
            'password' => 'SecretPass123',
            'status' => UserStatus::Suspended,
        ]);

        $disabled = $this->createUserWithRole('parent', [
            'username' => 'disabled_user',
            'password' => 'SecretPass123',
            'status' => UserStatus::Disabled,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'username' => 'suspended_user',
            'password' => 'SecretPass123',
        ])->assertForbidden()->assertJsonPath('code', 'account_inactive');

        $this->postJson('/api/v1/auth/login', [
            'username' => 'disabled_user',
            'password' => 'SecretPass123',
        ])->assertForbidden()->assertJsonPath('code', 'account_inactive');

        // An existing token for a newly suspended user must be rejected and revoked.
        $active = $this->createUserWithRole('student', ['username' => 'later_suspended']);
        $token = $active->createToken('mobile')->plainTextToken;
        $active->forceFill(['status' => UserStatus::Suspended])->save();

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertForbidden()
            ->assertJsonPath('code', 'account_inactive');

        $this->assertSame(0, $active->tokens()->count());
        $this->assertNotNull($suspended);
        $this->assertNotNull($disabled);
    }

    public function test_login_throttling_blocks_brute_force_attempts(): void
    {
        $this->createUserWithRole('student', [
            'username' => 'throttled_student',
            'password' => 'CorrectPass123',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/auth/login', [
                'username' => 'throttled_student',
                'password' => 'WrongPass123',
            ])->assertUnauthorized();
        }

        $this->postJson('/api/v1/auth/login', [
            'username' => 'throttled_student',
            'password' => 'CorrectPass123',
        ])->assertStatus(429)
            ->assertHeader('Retry-After');
    }

    public function test_authenticated_user_can_change_own_password(): void
    {
        $user = $this->createUserWithRole('student', [
            'username' => 'student_pw',
            'password' => 'OldPass123',
        ]);
        $otherToken = $user->createToken('old-device')->plainTextToken;
        $currentToken = $user->createToken('current-device')->plainTextToken;

        $this->withToken($currentToken)
            ->postJson('/api/v1/auth/password/change', [
                'current_password' => 'WrongOldPass',
                'password' => 'NewPass1234',
                'password_confirmation' => 'NewPass1234',
            ])->assertStatus(422);

        $this->withToken($currentToken)
            ->postJson('/api/v1/auth/password/change', [
                'current_password' => 'OldPass123',
                'password' => 'NewPass1234',
                'password_confirmation' => 'NewPass1234',
            ])->assertOk();

        $user->refresh();
        $this->assertTrue(Hash::check('NewPass1234', $user->password));
        // Other token revoked, current token preserved.
        $this->assertSame(1, $user->tokens()->count());
        $this->assertNotNull($otherToken);
        $this->assertTrue(AuditLog::where('action', 'auth.password_changed')->where('target_id', $user->id)->exists());
    }

    public function test_email_free_admin_password_recovery_flow(): void
    {
        $admin = $this->createUserWithRole('admin', ['username' => 'academy_admin']);
        $superAdmin = $this->createUserWithRole('super_admin', ['username' => 'academy_super']);
        $student = $this->createUserWithRole('student', [
            'username' => 'student_recover',
            'email' => null,
            'password' => 'OldStudent123',
        ]);

        // Public recovery request never leaks whether username exists.
        $r1 = $this->postJson('/api/v1/auth/password/recovery-request', ['username' => 'student_recover']);
        $r2 = $this->postJson('/api/v1/auth/password/recovery-request', ['username' => 'nobody_here']);
        $r1->assertStatus(202);
        $r2->assertStatus(202);
        $this->assertSame($r1->json('data.message'), $r2->json('data.message'));

        // Admin cannot issue recovery code for Super Admin.
        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/users/{$superAdmin->id}/recovery-code")
            ->assertForbidden();

        // Admin issues one-time recovery code for student without email.
        $issued = $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/users/{$student->id}/recovery-code", [
                'reason' => 'Student forgot password in class',
            ]);

        $issued->assertCreated()->assertJsonStructure(['data' => ['recovery_code', 'expires_at']]);
        $code = $issued->json('data.recovery_code');

        // Plaintext code is never stored in DB or audit logs.
        $record = PasswordRecoveryRequest::where('user_id', $student->id)->latest('id')->first();
        $this->assertNotSame($code, $record->token_hash);
        $this->assertSame(hash('sha256', $code), $record->token_hash);

        // Wrong code fails.
        $this->postJson('/api/v1/auth/password/recover', [
            'username' => 'student_recover',
            'recovery_code' => 'WRONGCODE1',
            'password' => 'Recovered1234',
            'password_confirmation' => 'Recovered1234',
        ])->assertStatus(422);

        // Valid code resets password and marks request completed.
        $this->postJson('/api/v1/auth/password/recover', [
            'username' => 'student_recover',
            'recovery_code' => $code,
            'password' => 'Recovered1234',
            'password_confirmation' => 'Recovered1234',
        ])->assertOk();

        $student->refresh();
        $this->assertTrue(Hash::check('Recovered1234', $student->password));

        // Code cannot be reused.
        $this->postJson('/api/v1/auth/password/recover', [
            'username' => 'student_recover',
            'recovery_code' => $code,
            'password' => 'AnotherPass1234',
            'password_confirmation' => 'AnotherPass1234',
        ])->assertStatus(422);
    }

    public function test_protected_endpoints_require_authentication(): void
    {
        $this->getJson('/api/v1/auth/me')->assertUnauthorized();
        $this->postJson('/api/v1/auth/logout')->assertUnauthorized();
        $this->postJson('/api/v1/auth/password/change')->assertUnauthorized();
        $this->getJson('/api/v1/student/profile')->assertUnauthorized();
        $this->getJson('/api/v1/parent/children')->assertUnauthorized();
        $this->getJson('/api/v1/admin/users')->assertUnauthorized();
    }
}
