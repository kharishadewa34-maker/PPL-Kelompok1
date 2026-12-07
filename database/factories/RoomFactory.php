<?php

namespace Database\Factories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Room> */
class RoomFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'number' => fake()->unique()->bothify('?-###'),
            'monthly_rate' => fake()->numberBetween(5, 20) * 100000,
            'is_available' => true,
        ];
    }
}
