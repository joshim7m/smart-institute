<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\EmployeeDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmployeeDetail>
 */
class EmployeeDetailFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'father_name' => fake()->name('male'),
            'mother_name' => fake()->name('female'),
            'address' => fake()->address(),
            'date_of_birth' => fake()->date(),
            'religion' => fake()->randomElement(['Islam', 'Hinduism', 'Christianity', 'Buddhism']),
            'nationality' => 'Bangladeshi',
            'nid' => fake()->numerify('##########'),
            'photo' => null,
        ];
    }
}
