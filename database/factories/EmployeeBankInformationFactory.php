<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\EmployeeBankInformation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmployeeBankInformation>
 */
class EmployeeBankInformationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'bank_name' => fake()->randomElement(['Sonali Bank', 'DBBL', 'BRAC Bank', 'Dutch-Bangla']),
            'branch_name' => fake()->city().' Branch',
            'account_holder' => fake()->name(),
            'account_number' => fake()->numerify('################'),
            'routing_number' => fake()->numerify('#########'),
        ];
    }
}
