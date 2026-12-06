<?php

namespace Database\Factories;

use App\Models\RandomFolderNumber;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RandomFolderNumber>
 */
class RandomFolderNumberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "random_number"=>fake()->numberBetween(1),
            "mark_of_assignment"=>'u',
            "user_assigned"=>fake()->numberBetween(1,140)
        ];
    }
}
