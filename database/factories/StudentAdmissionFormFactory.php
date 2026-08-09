<?php

namespace Database\Factories;

use App\Models\StudentAdmissionForm;
use App\Models\Trade;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentAdmissionForm>
 */
class StudentAdmissionFormFactory extends Factory
{
    public function definition(): array
    {
        return [
            'trade_id' => Trade::factory(),
            'name' => fake()->name(),
            'name_bn' => fake()->name(),
            'father_name' => fake()->name('male'),
            'father_bn' => fake()->name('male'),
            'mother_name' => fake()->name('female'),
            'mother_bn' => fake()->name('female'),
            'address' => fake()->address(),
            'date_of_birth' => fake()->date(max: '-10 years'),
            'religion' => fake()->randomElement(['Islam', 'Hinduism', 'Christianity', 'Buddhism']),
            'nationality' => 'Bangladeshi',
            'guardian_mobile' => fake()->regexify('/^01[3-9]\d{8}$/'),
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
