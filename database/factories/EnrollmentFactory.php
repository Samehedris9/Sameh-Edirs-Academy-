<?php

namespace Database\Factories;

use App\Models;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnrollmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_profile_id' => Models\StudentProfile::factory(),
            'group_id' => Models\Group::factory(),
            'status' => 'active',
            'enrolled_on' => '2026-09-01',
        ];
    }
}
