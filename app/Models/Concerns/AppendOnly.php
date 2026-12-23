<?php

namespace App\Models\Concerns;

use LogicException;

/** Rows are written once. Enforced for Eloquent model operations, not raw queries. */
trait AppendOnly
{
    public function initializeAppendOnly(): void
    {
        $this->timestamps = false;
    }

    public static function bootAppendOnly(): void
    {
        static::updating(fn () => throw new LogicException(static::class.' is append-only.'));
        static::deleting(fn () => throw new LogicException(static::class.' is append-only.'));
    }
}
