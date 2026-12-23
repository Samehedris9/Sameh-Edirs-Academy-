<?php

namespace Database\Factories;

use App\Models;
use Illuminate\Database\Eloquent\Factories\Factory;

class CurriculumUnitFactory extends Factory
{
    public function definition(): array
    {
        return [
            'curriculum_version_id' => Models\CurriculumVersion::factory(),
            'title_ar' => 'وحدة تجريبية',
            'position' => 1,
        ];
    }
}
