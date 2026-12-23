<?php

namespace Database\Factories;

use App\Models;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExamFactory extends Factory
{
    public function definition(): array
    {
        return [
            'group_id' => Models\Group::factory(),
            'subject_id' => Models\Subject::factory(),
            'title' => 'Test exam',
            'duration_minutes' => 30,
            'opens_at' => '2026-10-01 08:00:00',
            'closes_at' => '2026-10-02 08:00:00',
            'created_by' => Models\User::factory(),
        ];
    }
}
