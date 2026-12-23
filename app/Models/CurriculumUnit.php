<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CurriculumUnit extends Model
{
    use HasFactory;

    protected $fillable = ['curriculum_version_id', 'title_ar', 'title_en', 'position'];

    public function version(): BelongsTo
    {
        return $this->belongsTo(CurriculumVersion::class, 'curriculum_version_id');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(CurriculumLesson::class)->orderBy('position');
    }
}
