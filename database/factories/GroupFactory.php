<?php

namespace Database\Factories;

use App\Models;
use Illuminate\Database\Eloquent\Factories\Factory;

class GroupFactory extends Factory
{
    public function definition(): array
    {
        return [
            'academic_year_id' => Models\AcademicYear::factory(),
            'grade_id' => fn () => Models\Grade::query()->value('id'),
            'name' => 'Test group '.fake()->unique()->numberBetween(1, 100000),
        ];
    }
}
