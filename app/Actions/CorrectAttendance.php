<?php

namespace App\Actions;

use App\Models\AttendanceRecord;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CorrectAttendance
{
    public function __construct(private AuditLogger $audit) {}

    public function handle(User $actor, AttendanceRecord $record, string $status, string $reason): AttendanceRecord
    {
        if (! $actor->hasPermission('attendance.correct')) {
            throw new AuthorizationException;
        }
        if (trim($reason) === '') {
            throw new InvalidArgumentException('A correction reason is required.');
        }

        return DB::transaction(function () use ($actor, $record, $status, $reason) {
            $locked = AttendanceRecord::query()->lockForUpdate()->findOrFail($record->getKey());
            $old = $locked->status;
            $locked->applyCorrection($status);
            $locked->corrections()->create([
                'old_status' => $old,
                'new_status' => $status,
                'reason' => $reason,
                'corrected_by' => $actor->getKey(),
            ]);
            $this->audit->record($actor, 'attendance.corrected', $locked, ['status' => $old], ['status' => $status], $reason);

            return $locked;
        });
    }
}
