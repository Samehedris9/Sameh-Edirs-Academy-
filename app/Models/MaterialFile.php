<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialFile extends Model
{
    protected $fillable = ['learning_material_id', 'disk', 'path', 'original_name', 'mime_type', 'size_bytes', 'checksum'];

    protected $hidden = ['disk', 'path'];

    public function material(): BelongsTo
    {
        return $this->belongsTo(LearningMaterial::class, 'learning_material_id');
    }
}
