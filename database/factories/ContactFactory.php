<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contact>
 */
class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone' => '+593' . fake()->numberBetween(900000000, 999999999),
            'email' => fake()->safeEmail(),
            'notes' => fake()->optional()->paragraph(),
            'is_active' => true,
        ];
    }
}
