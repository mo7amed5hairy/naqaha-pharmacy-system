<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string ;

    public function definition(): array
    {
        return [
            'name' => fake('ar_SA')->name(),
            'employee_code' => (string) fake()->unique()->numberBetween(1000, 9999),
            'password_hash' => static:: ??= 'password',
            'remember_token' => Str::random(10),
        ];
    }
}
