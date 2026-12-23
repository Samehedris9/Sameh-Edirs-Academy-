<?php

namespace App\Models;

use App\Models\Concerns\AppendOnly;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExamAttemptQuestion extends Model
{
    use AppendOnly, HasFactory;

    protected $fillable = ['exam_attempt_id', 'source_question_id', 'type', 'body', 'options_snapshot', 'marks', 'position'];

    protected $hidden = ['options_snapshot'];

    protected function casts(): array
    {
        return ['options_snapshot' => 'array', 'marks' => 'decimal:2'];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(ExamAttempt::class, 'exam_attempt_id');
    }

    public function answer(): HasOne
    {
        return $this->hasOne(ExamAnswer::class);
    }
}
