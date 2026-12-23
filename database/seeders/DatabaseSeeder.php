<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Reference data only: no accounts, passwords or curriculum content. */
    public function run(): void
    {
        $this->call([GradeSeeder::class, RolePermissionSeeder::class]);
    }
}
