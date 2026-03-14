<?php

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\Template;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'conversation_id' => Conversation::factory(),
            'template_id' => Template::factory(),
            'content' => fake()->paragraph(),
            'direction' => fake()->randomElement(['inbound', 'outbound']),
            'status' => fake()->randomElement(['pending', 'sent', 'delivered']),
            'sent_at' => fake()->dateTimeBetween('-1 week', 'now'),
        ];
    }
}
