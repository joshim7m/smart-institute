<?php

namespace Database\Factories;

use App\Models\Institute;
use App\Models\InstituteDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InstituteDetail>
 */
class InstituteDetailFactory extends Factory
{
    public function definition(): array
    {
        return [
            'institute_id' => Institute::factory(),
            'description' => fake()->paragraph(),
            'established_date' => fake()->date(),
            'registration_number' => fake()->numerify('REG-########'),
        ];
    }
}
