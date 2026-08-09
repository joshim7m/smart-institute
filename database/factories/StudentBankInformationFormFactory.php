<?php

namespace Database\Factories;

use App\Models\StudentBankInformationForm;
use App\Models\Trade;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentBankInformationForm>
 */
class StudentBankInformationFormFactory extends Factory
{
    public function definition(): array
    {
        return [
            'trade_id' => Trade::factory(),
            'student_name' => fake()->name(),
            'phone' => fake()->unique()->regexify('/^01[3-9]\d{8}$/'),
            'nid' => fake()->numerify('##########'),
            'bank_name' => fake()->randomElement(['Sonali Bank', 'DBBL', 'BRAC Bank', 'Dutch-Bangla']),
            'branch_name' => fake()->city().' Branch',
            'account_holder' => fake()->name(),
            'account_number' => fake()->numerify('################'),
            'routing_number' => fake()->numerify('#########'),
        ];
    }
}
