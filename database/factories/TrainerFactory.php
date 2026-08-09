<?php

namespace Database\Factories;

use App\Models\Trade;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trainer>
 */
class TrainerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->trainer(),
            'trade_id' => Trade::factory(),
            'qualification' => fake()->sentence(3),
            'joining_date' => fake()->date(),
            'is_active' => true,
        ];
    }
}
