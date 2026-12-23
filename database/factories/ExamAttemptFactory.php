<?php

namespace Database\Factories;

use App\Models;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExamAttemptFactory extends Factory
{
    public function definition(): array
    {
        return [
            'exam_id' => Models\Exam::factory(),
            'student_profile_id' => Models\StudentProfile::factory(),
            'attempt_number' => 1,
            'started_at' => '2026-10-01 09:00:00',
            'expires_at' => '2026-10-01 09:30:00',
            'exam_snapshot' => ['title' => 'Test exam'],
            'total_marks' => 10,
        ];
    }
}
