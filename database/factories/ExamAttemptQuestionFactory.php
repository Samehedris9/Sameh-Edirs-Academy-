<?php

namespace Database\Factories;

use App\Models;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExamAttemptQuestionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'exam_attempt_id' => Models\ExamAttempt::factory(),
            'type' => 'single_choice',
            'body' => 'Snapshot text',
            'options_snapshot' => [['body' => 'A', 'is_correct' => true]],
            'marks' => 10,
            'position' => 1,
        ];
    }
}
