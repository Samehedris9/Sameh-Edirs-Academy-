<?php

namespace Database\Factories;

use App\Models;
use Illuminate\Database\Eloquent\Factories\Factory;

class CurriculumVersionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'subject_id' => Models\Subject::factory(),
            'grade_id' => fn () => Models\Grade::query()->value('id'),
            'label' => 'test-'.fake()->unique()->numberBetween(1, 100000),
        ];
    }
}
