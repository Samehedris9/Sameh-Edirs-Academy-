<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use LogicException;

class ExamAttempt extends Model
{
    use HasFactory;

    protected $fillable = ['exam_id', 'student_profile_id', 'attempt_number', 'started_at', 'expires_at', 'exam_snapshot', 'total_marks'];

    protected function casts(): array
    {
        return ['started_at' => 'datetime', 'expires_at' => 'datetime', 'submitted_at' => 'datetime', 'exam_snapshot' => 'array', 'total_marks' => 'decimal:2'];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class, 'student_profile_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ExamAttemptQuestion::class)->orderBy('position');
    }

    public function result(): HasOne
    {
        return $this->hasOne(ExamResult::class);
    }

    protected static function booted(): void
    {
        static::updating(function (self $attempt) {
            if ($attempt->isDirty(['exam_id', 'student_profile_id', 'attempt_number', 'started_at', 'exam_snapshot', 'total_marks'])) {
                throw new LogicException('The historical snapshot of an exam attempt cannot change.');
            }
        });
        static::deleting(fn () => throw new LogicException('Exam attempts cannot be deleted.'));
    }
}
