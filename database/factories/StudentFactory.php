<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\Trade;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'name_bn' => fake()->name(),
            'mobile' => fake()->unique()->regexify('/^01[3-9]\d{8}$/'),
            'trade_id' => Trade::factory(),
            'joining_date' => fake()->date(),
            'is_active' => true,
        ];
    }
}
