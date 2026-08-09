<?php

namespace Database\Factories;

use App\Models\Trainer;
use App\Models\TrainerDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainerDetail>
 */
class TrainerDetailFactory extends Factory
{
    public function definition(): array
    {
        return [
            'trainer_id' => Trainer::factory(),
            'father_name' => fake()->name('male'),
            'mother_name' => fake()->name('female'),
            'present_address' => fake()->address(),
            'permanent_address' => fake()->address(),
            'date_of_birth' => fake()->date(),
            'religion' => fake()->randomElement(['Islam', 'Hinduism', 'Christianity', 'Buddhism']),
            'nationality' => 'Bangladeshi',
            'mobile' => fake()->unique()->regexify('/^01[3-9]\d{8}$/'),
            'nid' => fake()->numerify('##########'),
            'photo' => null,
        ];
    }
}
