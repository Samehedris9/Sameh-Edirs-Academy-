<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicYearFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'TEST-'.fake()->unique()->numberBetween(1, 100000),
            'starts_on' => '2026-09-01',
            'ends_on' => '2027-06-30',
        ];
    }
}
