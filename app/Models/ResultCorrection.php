<?php

namespace App\Models;

use App\Models\Concerns\AppendOnly;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResultCorrection extends Model
{
    use AppendOnly;

    protected $fillable = ['exam_result_id', 'old_score', 'new_score', 'reason', 'corrected_by'];

    protected function casts(): array
    {
        return ['old_score' => 'decimal:2', 'new_score' => 'decimal:2'];
    }

    public function result(): BelongsTo
    {
        return $this->belongsTo(ExamResult::class, 'exam_result_id');
    }
}
