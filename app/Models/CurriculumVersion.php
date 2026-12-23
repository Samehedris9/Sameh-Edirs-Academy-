<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CurriculumVersion extends Model
{
    use HasFactory;

    protected $fillable = ['subject_id', 'grade_id', 'curriculum_source_id', 'label'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(CurriculumSource::class, 'curriculum_source_id');
    }

    public function units(): HasMany
    {
        return $this->hasMany(CurriculumUnit::class)->orderBy('position');
    }
}
