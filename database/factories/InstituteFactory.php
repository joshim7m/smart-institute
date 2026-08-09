<?php

namespace Database\Factories;

use App\Models\Institute;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Institute>
 */
class InstituteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company(),
            'slug' => fake()->unique()->slug(2),
            'phone' => fake()->regexify('/^01[3-9]\d{8}$/'),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->address(),
            'logo' => null,
            'website' => 'https://'.fake()->domainName(),
        ];
    }
}
