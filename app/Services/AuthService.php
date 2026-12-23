<?php

namespace App\Services;

use App\Enums\AccountType;
use App\Enums\RoleName;
use App\Exceptions\AuthException;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService
{
    // Pre-computed bcrypt hash used when a username is not found so timing matches a real check.
    private const DUMMY_HASH = '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

    private const MAX_ATTEMPTS = 5;

    private const MAX_IP_ATTEMPTS = 25;

    private const DECAY_SECONDS = 60;

    public function __construct(private readonly AuditLogger $audit) {}

    /** @return array{user: User, token: ?string, expires_at: ?string} */
    public function attemptLogin(
        Request $request,
        string $username,
        string $password,
        bool $issueToken = false,
        ?string $deviceName = null,
    ): array {
        $normalized = mb_strtolower(trim($username));
        $ip = (string) $request->ip();
        $userKey = 'login:'.sha1($normalized.'|'.$ip);
        $ipKey = 'login_ip:'.sha1($ip);

        if (RateLimiter::tooManyAttempts($userKey, self::MAX_ATTEMPTS) || RateLimiter::tooManyAttempts($ipKey, self::MAX_IP_ATTEMPTS)) {
            $seconds = max(
                RateLimiter::availableIn($userKey),
                RateLimiter::availableIn($ipKey),
                1,
            );
            throw new AuthException(
                __('auth.throttle', ['seconds' => $seconds]),
                429,
                'too_many_attempts',
                ['Retry-After' => (string) $seconds],
            );
        }

        $user = User::query()->where('username', $normalized)->first();

        if ($user === null) {
            Hash::check($password, self::DUMMY_HASH);
            $this->hitLimiters($userKey, $ipKey);
            throw new AuthException(__('auth.failed'), 401, 'invalid_credentials');
        }

        if (! Hash::check($password, $user->password)) {
            $this->hitLimiters($userKey, $ipKey);
            throw new AuthException(__('auth.failed'), 401, 'invalid_credentials');
        }

        if (! $user->isActive()) {
            $this->hitLimiters($userKey, $ipKey);
            $this->audit->record($user, 'auth.login_blocked_inactive', $user, null, ['status' => $user->status->value]);
            throw new AuthException(__('auth.account_inactive'), 403, 'account_inactive');
        }

        if (! $this->hasValidActiveRole($user)) {
            $this->hitLimiters($userKey, $ipKey);
            $this->audit->record($user, 'auth.login_blocked_role', $user);
            throw new AuthException(__('auth.account_inactive'), 403, 'role_inactive');
        }

        RateLimiter::clear($userKey);

        if ($issueToken) {
            $minutes = (int) config('sanctum.expiration', 60 * 24 * 7);
            $expiresAt = now()->addMinutes($minutes);
            $plainTextToken = $user->createToken(
                $deviceName ?: 'api-client',
                ['*'],
                $expiresAt,
            )->plainTextToken;

            $this->audit->record($user, 'auth.login_token', $user);

            return [
                'user' => $user,
                'token' => $plainTextToken,
                'expires_at' => $expiresAt->toISOString(),
            ];
        }

        Auth::guard('web')->login($user);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        $this->audit->record($user, 'auth.login_session', $user);

        return [
            'user' => $user,
            'token' => null,
            'expires_at' => null,
        ];
    }

    public function logout(Request $request): void
    {
        $user = $request->user();

        if ($user !== null) {
            $token = $user->currentAccessToken();
            if ($token instanceof PersonalAccessToken) {
                $token->delete();
            }
            $this->audit->record($user, 'auth.logout', $user);
        }

        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
    }

    private function hitLimiters(string $userKey, string $ipKey): void
    {
        RateLimiter::hit($userKey, self::DECAY_SECONDS);
        RateLimiter::hit($ipKey, self::DECAY_SECONDS);
    }

    private function hasValidActiveRole(User $user): bool
    {
        $role = $user->activeRole();

        return match ($user->account_type) {
            AccountType::Staff => in_array($role, [RoleName::SuperAdmin->value, RoleName::Admin->value], true),
            AccountType::Student => $role === RoleName::Student->value,
            AccountType::Parent => $role === RoleName::Parent->value,
        };
    }
}
