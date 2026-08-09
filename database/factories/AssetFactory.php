<?php

namespace Database\Factories;

use App\Models\Asset;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Asset>
 */
class AssetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'type' => fake()->randomElement(['Equipment', 'Furniture', 'Vehicle', 'Electronics']),
            'purchase_date' => fake()->date(),
            'purchase_price' => fake()->randomFloat(2, 1000, 100000),
            'current_value' => fake()->randomFloat(2, 500, 90000),
            'quantity' => fake()->numberBetween(1, 20),
            'description' => fake()->sentence(),
        ];
    }
}
