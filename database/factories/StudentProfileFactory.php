<?php

namespace Database\Factories;

use App\Models;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => Models\User::factory()->student(),
            'student_code' => 'TEST-'.fake()->unique()->numberBetween(1, 100000),
            'grade_id' => fn () => Models\Grade::query()->value('id'),
        ];
    }
}
