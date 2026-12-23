<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use LogicException;

class ExamResult extends Model
{
    use HasFactory;

    protected $fillable = ['exam_attempt_id', 'score', 'max_score'];

    protected function casts(): array
    {
        return ['score' => 'decimal:2', 'max_score' => 'decimal:2', 'approved_at' => 'datetime', 'published_at' => 'datetime'];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(ExamAttempt::class, 'exam_attempt_id');
    }

    public function corrections(): HasMany
    {
        return $this->hasMany(ResultCorrection::class);
    }

    private bool $correcting = false;

    protected static function booted(): void
    {
        static::updating(function (self $result) {
            $locked = in_array($result->getOriginal('status'), ['approved', 'published'], true);
            if ($locked && $result->isDirty(['score', 'max_score', 'exam_attempt_id']) && ! $result->correcting) {
                throw new LogicException('Approved results change only through CorrectExamResult.');
            }
        });
        static::deleting(fn () => throw new LogicException('Results cannot be deleted.'));
    }

    /** Students and parents may only ever be shown published results. */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published');
    }

    /** @internal for CorrectExamResult only */
    public function applyCorrection(string $score): void
    {
        $this->correcting = true;
        try {
            $this->update(['score' => $score]);
        } finally {
            $this->correcting = false;
        }
    }
}
