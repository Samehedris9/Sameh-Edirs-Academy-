<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\RoleName;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function __construct(private readonly AuditLogger $audit) {}

    public function index(): JsonResponse
    {
        $users = User::query()
            ->select(['id', 'name', 'username', 'email', 'phone', 'account_type', 'status', 'locale', 'created_at'])
            ->with('roles:id,name')
            ->latest('id')
            ->paginate(25);

        return response()->json(['data' => $users]);
    }

    public function disable(Request $request, User $user): JsonResponse
    {
        $actor = $request->user();

        if ($user->id === $actor->id) {
            return response()->json(['message' => __('auth.forbidden')], 403);
        }

        if ($user->hasRole(RoleName::SuperAdmin) && ! $actor->hasRole(RoleName::SuperAdmin)) {
            return response()->json(['message' => __('auth.forbidden')], 403);
        }

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $before = ['status' => $user->status->value];

        DB::transaction(function () use ($actor, $user, $before, $validated): void {
            $user->forceFill(['status' => UserStatus::Disabled])->save();
            $user->revokeAllAuthTokens();

            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->delete();

            $this->audit->record(
                $actor,
                'user.disabled',
                $user,
                $before,
                ['status' => UserStatus::Disabled->value],
                $validated['reason'] ?? null,
            );
        });

        return response()->json([
            'data' => [
                'id' => $user->id,
                'status' => $user->status->value,
            ],
        ]);
    }
}
