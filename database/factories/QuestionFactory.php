<?php

namespace Database\Factories;

use App\Models;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'subject_id' => Models\Subject::factory(),
            'grade_id' => fn () => Models\Grade::query()->value('id'),
            'type' => 'single_choice',
            'body' => 'Test question',
            'default_marks' => 1,
            'created_by' => Models\User::factory(),
        ];
    }
}
