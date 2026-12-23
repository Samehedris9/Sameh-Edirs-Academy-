<?php

namespace Database\Support;

use Illuminate\Support\Facades\DB;

class Schema
{
    /** CHECK constraints (MySQL 8.0.16+ / MariaDB 10.2+). The project does not support SQLite. */
    public static function check(string $table, string $name, string $expression): void
    {
        DB::statement("ALTER TABLE `{$table}` ADD CONSTRAINT `{$name}` CHECK ({$expression})");
    }
}
