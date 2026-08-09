<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'name_bn' => fake()->name(),
            'employee_code' => fake()->unique()->numerify('EMP-####'),
            'designation' => fake()->jobTitle(),
            'department' => fake()->randomElement(['Accounts', 'IT', 'Admin', 'Training']),
            'joining_date' => fake()->date(),
            'is_active' => true,
        ];
    }
}
