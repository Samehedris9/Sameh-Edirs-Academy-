<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SubjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'TEST-'.fake()->unique()->numberBetween(1, 100000),
            'name_ar' => 'مادة تجريبية',
            'name_en' => 'Test subject',
        ];
    }
}
