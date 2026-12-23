<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    protected $fillable = ['group_id', 'subject_id', 'curriculum_lesson_id', 'title', 'instructions', 'max_marks', 'due_at', 'created_by'];

    protected function casts(): array
    {
        return ['max_marks' => 'decimal:2', 'due_at' => 'datetime'];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class);
    }
}
