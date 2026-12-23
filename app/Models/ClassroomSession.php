<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassroomSession extends Model
{
    use HasFactory;

    protected $fillable = ['group_id', 'schedule_id', 'subject_id', 'title', 'starts_at', 'ends_at', 'status', 'delivery_mode', 'meeting_provider', 'meeting_url', 'recording_url', 'created_by'];

    protected $hidden = ['meeting_url', 'recording_url'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'meeting_url' => 'encrypted', 'recording_url' => 'encrypted'];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}
