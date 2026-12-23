<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\AccountType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\CompleteRecoveryRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RecoveryRequest;
use App\Http\Resources\AuthUserResource;
use App\Models\User;
use App\Services\AuthService;
use App\Services\PasswordRecoveryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $auth,
        private readonly PasswordRecoveryService $recovery,
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $issueToken = $request->boolean('token') && ! EnsureFrontendRequestsAreStateful::fromFrontend($request);

        $result = $this->auth->attemptLogin(
            $request,
            $request->string('username')->toString(),
            $request->string('password')->toString(),
            $issueToken,
            $request->input('device_name'),
        );

        $user = $this->loadAuthContext($result['user']);

        $payload = [
            'user' => (new AuthUserResource($user))->resolve($request),
        ];

        if ($result['token'] !== null) {
            $payload['token'] = $result['token'];
            $payload['token_type'] = 'Bearer';
            $payload['expires_at'] = $result['expires_at'];
        }

        return response()->json(['data' => $payload]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $this->loadAuthContext($request->user());

        return response()->json([
            'data' => [
                'user' => (new AuthUserResource($user))->resolve($request),
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $this->auth->logout($request);

        return response()->json([
            'data' => ['message' => __('auth.logged_out')],
        ]);
    }

    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $user = $request->user();

        $this->recovery->changeOwnPassword(
            $user,
            $request->string('current_password')->toString(),
            $request->string('password')->toString(),
            $user->currentAccessToken(),
        );

        return response()->json([
            'data' => ['message' => __('auth.password_changed')],
        ]);
    }

    public function requestRecovery(RecoveryRequest $request): JsonResponse
    {
        $this->recovery->requestRecovery(
            $request->string('username')->toString(),
            $request->input('note'),
            (string) $request->ip(),
        );

        return response()->json([
            'data' => ['message' => __('auth.recovery_requested')],
        ], 202);
    }

    public function completeRecovery(CompleteRecoveryRequest $request): JsonResponse
    {
        $this->recovery->completeRecovery(
            $request->string('username')->toString(),
            $request->string('recovery_code')->toString(),
            $request->string('password')->toString(),
            (string) $request->ip(),
        );

        return response()->json([
            'data' => ['message' => __('auth.recovery_completed')],
        ]);
    }

    private function loadAuthContext(User $user): User
    {
        return match ($user->account_type) {
            AccountType::Student => $user->loadMissing('studentProfile'),
            AccountType::Parent => $user->loadMissing('parentProfile.activeStudents.user'),
            AccountType::Staff => $user,
        };
    }
}
