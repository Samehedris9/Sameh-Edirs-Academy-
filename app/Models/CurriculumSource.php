<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CurriculumSource extends Model
{
    protected $fillable = ['title', 'publisher', 'edition', 'source_year', 'file_path'];

    protected $hidden = ['file_path'];

    protected function casts(): array
    {
        return ['reviewed_at' => 'datetime'];
    }

    public function versions(): HasMany
    {
        return $this->hasMany(CurriculumVersion::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
