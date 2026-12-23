<?php

namespace Database\Factories;

use App\Models;
use Illuminate\Database\Eloquent\Factories\Factory;

class CurriculumLessonFactory extends Factory
{
    public function definition(): array
    {
        return [
            'curriculum_unit_id' => Models\CurriculumUnit::factory(),
            'title_ar' => 'درس تجريبي',
            'position' => 1,
        ];
    }
}
