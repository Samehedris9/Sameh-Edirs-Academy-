<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\IssueRecoveryCodeRequest;
use App\Models\PasswordRecoveryRequest;
use App\Models\User;
use App\Services\PasswordRecoveryService;
use Illuminate\Http\JsonResponse;

class PasswordRecoveryController extends Controller
{
    public function __construct(private readonly PasswordRecoveryService $recovery) {}

    public function index(): JsonResponse
    {
        $requests = PasswordRecoveryRequest::query()
            ->with(['user:id,name,username,account_type,status', 'issuer:id,name,username'])
            ->latest('id')
            ->paginate(25);

        return response()->json(['data' => $requests]);
    }

    public function issue(IssueRecoveryCodeRequest $request, User $user): JsonResponse
    {
        $result = $this->recovery->issueAdminRecoveryCode(
            $request->user(),
            $user,
            $request->integer('ttl_minutes', 30),
            $request->input('reason'),
        );

        return response()->json([
            'data' => [
                'recovery_request_id' => $result['request']->id,
                'username' => $user->username,
                'recovery_code' => $result['recovery_code'],
                'expires_at' => $result['request']->expires_at?->toISOString(),
            ],
        ], 201);
    }
}
