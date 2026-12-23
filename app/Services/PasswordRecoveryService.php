<?php

namespace App\Services;

use App\Enums\RoleName;
use App\Exceptions\AuthException;
use App\Models\PasswordRecoveryRequest;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Sanctum\PersonalAccessToken;

class PasswordRecoveryService
{
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    private const CODE_LENGTH = 10;

    private const MAX_RECOVERY_ATTEMPTS = 5;

    public function __construct(private readonly AuditLogger $audit) {}

    public function changeOwnPassword(User $user, string $currentPassword, string $newPassword, ?object $currentToken = null): void
    {
        if (! Hash::check($currentPassword, $user->password)) {
            throw new AuthException(__('auth.current_password_invalid'), 422, 'current_password_invalid');
        }

        if (Hash::check($newPassword, $user->password)) {
            throw new AuthException(__('auth.password_must_differ'), 422, 'password_must_differ');
        }

        DB::transaction(function () use ($user, $newPassword, $currentToken): void {
            $user->forceFill(['password' => $newPassword])->save();

            if ($currentToken instanceof PersonalAccessToken) {
                $user->tokens()->where('id', '!=', $currentToken->id)->delete();
            } else {
                $user->revokeAllAuthTokens();
            }

            $this->audit->record($user, 'auth.password_changed', $user);
        });
    }

    public function requestRecovery(string $username, ?string $note, string $ip): void
    {
        $normalized = mb_strtolower(trim($username));
        $key = 'recovery_req:'.sha1($normalized.'|'.$ip);

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = max(RateLimiter::availableIn($key), 1);
            throw new AuthException(
                __('auth.throttle', ['seconds' => $seconds]),
                429,
                'too_many_attempts',
                ['Retry-After' => (string) $seconds],
            );
        }

        RateLimiter::hit($key, 300);

        $user = User::query()->where('username', $normalized)->first();
        if ($user === null || ! $user->isActive()) {
            return;
        }

        DB::transaction(function () use ($user, $note, $ip): void {
            PasswordRecoveryRequest::query()
                ->where('user_id', $user->id)
                ->where('status', 'pending')
                ->update(['status' => 'cancelled']);

            $record = PasswordRecoveryRequest::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'requested_ip' => $ip,
                'note' => $note,
            ]);

            $this->audit->record($user, 'auth.recovery_requested', $record);
        });
    }

    /** @return array{request: PasswordRecoveryRequest, recovery_code: string} */
    public function issueAdminRecoveryCode(User $actor, User $target, int $ttlMinutes = 30, ?string $reason = null): array
    {
        if (! $actor->hasPermission('users.update')) {
            throw new AuthorizationException(__('auth.forbidden'));
        }

        if ($target->hasRole(RoleName::SuperAdmin) && ! $actor->hasRole(RoleName::SuperAdmin)) {
            throw new AuthorizationException(__('auth.forbidden'));
        }

        if (! $target->isActive()) {
            throw new AuthException(__('auth.cannot_recover_inactive'), 422, 'cannot_recover_inactive');
        }

        $code = $this->generateRecoveryCode();
        $hash = hash('sha256', $code);

        $record = DB::transaction(function () use ($actor, $target, $hash, $ttlMinutes, $reason): PasswordRecoveryRequest {
            PasswordRecoveryRequest::query()
                ->where('user_id', $target->id)
                ->whereIn('status', ['pending', 'issued'])
                ->update(['status' => 'cancelled']);

            $record = PasswordRecoveryRequest::create([
                'user_id' => $target->id,
                'status' => 'issued',
                'token_hash' => $hash,
                'issued_by' => $actor->id,
                'issued_at' => now(),
                'expires_at' => now()->addMinutes($ttlMinutes),
                'attempts' => 0,
            ]);

            $this->audit->record(
                $actor,
                'auth.recovery_code_issued',
                $target,
                null,
                ['recovery_request_id' => $record->id, 'expires_at' => $record->expires_at?->toISOString()],
                $reason,
            );

            return $record;
        });

        return [
            'request' => $record,
            'recovery_code' => $code,
        ];
    }

    public function completeRecovery(string $username, string $code, string $newPassword, string $ip): void
    {
        $normalized = mb_strtolower(trim($username));
        $key = 'recovery_complete:'.sha1($normalized.'|'.$ip);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = max(RateLimiter::availableIn($key), 1);
            throw new AuthException(
                __('auth.throttle', ['seconds' => $seconds]),
                429,
                'too_many_attempts',
                ['Retry-After' => (string) $seconds],
            );
        }

        $user = User::query()->where('username', $normalized)->first();
        if ($user === null || ! $user->isActive()) {
            RateLimiter::hit($key, 300);
            throw new AuthException(__('auth.invalid_recovery_code'), 422, 'invalid_recovery_code');
        }

        $record = PasswordRecoveryRequest::query()
            ->where('user_id', $user->id)
            ->where('status', 'issued')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if ($record === null || $record->token_hash === null || $record->attempts >= self::MAX_RECOVERY_ATTEMPTS) {
            RateLimiter::hit($key, 300);
            throw new AuthException(__('auth.invalid_recovery_code'), 422, 'invalid_recovery_code');
        }

        $submittedHash = hash('sha256', strtoupper(trim($code)));
        if (! hash_equals($record->token_hash, $submittedHash)) {
            $attempts = $record->attempts + 1;
            $record->forceFill([
                'attempts' => $attempts,
                'status' => $attempts >= self::MAX_RECOVERY_ATTEMPTS ? 'expired' : 'issued',
            ])->save();

            RateLimiter::hit($key, 300);
            throw new AuthException(__('auth.invalid_recovery_code'), 422, 'invalid_recovery_code');
        }

        DB::transaction(function () use ($user, $record, $newPassword): void {
            $user->forceFill(['password' => $newPassword])->save();
            $user->revokeAllAuthTokens();

            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->delete();

            $record->forceFill([
                'status' => 'completed',
                'completed_at' => now(),
                'token_hash' => null,
            ])->save();

            $this->audit->record($user, 'auth.password_recovered', $user);
        });

        RateLimiter::clear($key);
    }

    private function generateRecoveryCode(): string
    {
        $max = strlen(self::ALPHABET) - 1;
        $code = '';

        for ($i = 0; $i < self::CODE_LENGTH; $i++) {
            $code .= self::ALPHABET[random_int(0, $max)];
        }

        return $code;
    }
}
