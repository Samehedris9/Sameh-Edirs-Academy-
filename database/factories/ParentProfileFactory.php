<?php

namespace Database\Factories;

use App\Models;
use Illuminate\Database\Eloquent\Factories\Factory;

class ParentProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => Models\User::factory()->parentAccount(),
        ];
    }
}
