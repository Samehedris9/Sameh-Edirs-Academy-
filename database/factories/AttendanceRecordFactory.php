<?php

namespace Database\Factories;

use App\Models;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceRecordFactory extends Factory
{
    public function definition(): array
    {
        return [
            'classroom_session_id' => Models\ClassroomSession::factory(),
            'student_profile_id' => Models\StudentProfile::factory(),
            'status' => 'present',
            'recorded_by' => Models\User::factory(),
        ];
    }
}
