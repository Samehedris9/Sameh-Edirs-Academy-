<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ParentStudent extends Pivot
{
    protected $table = 'parent_student';

    public $incrementing = true;

    protected function casts(): array
    {
        return ['authorized_at' => 'datetime', 'revoked_at' => 'datetime'];
    }
}
