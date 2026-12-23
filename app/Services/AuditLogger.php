<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditLogger
{
    private const SECRETS = ['password', 'remember_token', 'token', 'secret', 'meeting_url', 'recording_url', 'options_snapshot'];

    public function record(?User $actor, string $action, Model $target, ?array $before = null, ?array $after = null, ?string $reason = null): AuditLog
    {
        $clean = fn (?array $values) => $values === null ? null : array_diff_key($values, array_flip(self::SECRETS));

        return AuditLog::create([
            'actor_id' => $actor?->getKey(),
            'action' => $action,
            'target_type' => $target->getMorphClass(),
            'target_id' => $target->getKey(),
            'reason' => $reason,
            'before' => $clean($before),
            'after' => $clean($after),
            'ip_address' => app()->runningInConsole() ? null : request()->ip(),
            'user_agent' => app()->runningInConsole() ? null : mb_substr((string) request()->userAgent(), 0, 500),
        ]);
    }
}
