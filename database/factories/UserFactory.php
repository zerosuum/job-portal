<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Faker\Generator as Faker;

class UserFactory extends Factory
{
    protected $model = User::class;

public function definition(): array
{
    static $i = 1;

    return [
        'name'              => 'User ' . $i,
        'email'             => 'user' . $i++ . '@example.com',
        'email_verified_at' => now(),
        'password'          => bcrypt('password123'),
        'role'              => 'jobseeker',
        'remember_token'    => Str::random(10),
    ];
}

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}