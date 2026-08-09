<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\StudentBankInformation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentBankInformation>
 */
class StudentBankInformationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'bank_name' => fake()->randomElement(['Sonali Bank', 'DBBL', 'BRAC Bank', 'Dutch-Bangla']),
            'branch_name' => fake()->city().' Branch',
            'account_holder' => fake()->name(),
            'account_number' => fake()->numerify('################'),
            'routing_number' => fake()->numerify('#########'),
        ];
    }
}
