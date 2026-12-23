<?php

namespace Database\Factories;

use App\Models;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExamResultFactory extends Factory
{
    public function definition(): array
    {
        return [
            'exam_attempt_id' => Models\ExamAttempt::factory(),
            'score' => 5,
            'max_score' => 10,
        ];
    }
}
