<?php

namespace Database\Factories;

use App\Models;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassroomSessionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'group_id' => Models\Group::factory(),
            'title' => 'Test session',
            'starts_at' => '2026-10-01 10:00:00',
            'ends_at' => '2026-10-01 11:00:00',
            'created_by' => Models\User::factory(),
        ];
    }
}
