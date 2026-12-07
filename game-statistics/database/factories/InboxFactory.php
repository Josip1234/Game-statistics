<?php

namespace Database\Factories;

use App\Models\Inbox;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inbox>
 */
class InboxFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "subject"=>fake()->realText(20),
            "message"=>fake()->realText,
            "sender"=>fake()->numberBetween(1,140),
            "receiver"=>fake()->numberBetween(1,140),
            "message_sent"=>fake()->dateTime(),
            "message_recieved"=>fake()->dateTime()
        ];
    }
}
