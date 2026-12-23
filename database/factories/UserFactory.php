<?php

namespace Database\Factories;

use App\Enums\AccountType;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => 'test_'.Str::lower(Str::random(12)),
            'email' => fake()->unique()->safeEmail(),
            'password' => Str::random(40),
            'account_type' => AccountType::Staff,
            'status' => UserStatus::Active,
        ];
    }

    public function student(): static
    {
        return $this->state(['account_type' => AccountType::Student]);
    }

    public function parentAccount(): static
    {
        return $this->state(['account_type' => AccountType::Parent]);
    }
}
