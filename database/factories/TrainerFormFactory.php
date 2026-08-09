<?php

namespace Database\Factories;

use App\Models\Trade;
use App\Models\TrainerForm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainerForm>
 */
class TrainerFormFactory extends Factory
{
    public function definition(): array
    {
        return [
            'trade_id' => Trade::factory(),
            'name' => fake()->name(),
            'phone' => fake()->unique()->regexify('/^01[3-9]\d{8}$/'),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->address(),
            'qualification' => fake()->sentence(4),
            'experience' => fake()->sentence(4),
            'date_of_birth' => fake()->date(max: '-10 years'),
            'nid' => fake()->numerify('##########'),
            'photo_path' => null,
            'nid_path' => null,
            'signature_path' => null,
            'status' => 'pending',
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
        ]);
    }
}
