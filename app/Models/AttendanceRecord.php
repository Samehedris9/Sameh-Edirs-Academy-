<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use LogicException;

class AttendanceRecord extends Model
{
    use HasFactory;

    protected $fillable = ['classroom_session_id', 'student_profile_id', 'status', 'recorded_by'];

    public function session(): BelongsTo
    {
        return $this->belongsTo(ClassroomSession::class, 'classroom_session_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class, 'student_profile_id');
    }

    public function corrections(): HasMany
    {
        return $this->hasMany(AttendanceCorrection::class);
    }

    private bool $correcting = false;

    protected static function booted(): void
    {
        static::updating(function (self $record) {
            if ($record->isDirty(['status', 'student_profile_id', 'classroom_session_id']) && ! $record->correcting) {
                throw new LogicException('Attendance changes must go through CorrectAttendance.');
            }
        });
        static::deleting(fn () => throw new LogicException('Attendance records cannot be deleted.'));
    }

    /** @internal for CorrectAttendance only */
    public function applyCorrection(string $status): void
    {
        $this->correcting = true;
        try {
            $this->update(['status' => $status]);
        } finally {
            $this->correcting = false;
        }
    }
}
