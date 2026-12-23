<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamAnswer extends Model
{
    protected $fillable = ['exam_attempt_question_id', 'answer'];

    protected function casts(): array
    {
        return ['answer' => 'array', 'awarded_marks' => 'decimal:2', 'graded_at' => 'datetime', 'is_auto_graded' => 'boolean'];
    }

    public function attemptQuestion(): BelongsTo
    {
        return $this->belongsTo(ExamAttemptQuestion::class, 'exam_attempt_question_id');
    }
}
