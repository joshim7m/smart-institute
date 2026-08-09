<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\StudentDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentDetail>
 */
class StudentDetailFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'father_name' => fake()->name('male'),
            'father_bn' => fake()->name('male'),
            'mother_name' => fake()->name('female'),
            'mother_bn' => fake()->name('female'),
            'address' => fake()->address(),
            'date_of_birth' => fake()->date(),
            'religion' => fake()->randomElement(['Islam', 'Hinduism', 'Christianity', 'Buddhism']),
            'nationality' => 'Bangladeshi',
            'guardian_mobile' => fake()->regexify('/^01[3-9]\d{8}$/'),
            'nid' => fake()->numerify('##########'),
            'photo_path' => null,
            'nid_path' => null,
            'signature_path' => null,
        ];
    }
}
