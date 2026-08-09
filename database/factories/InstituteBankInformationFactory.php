<?php

namespace Database\Factories;

use App\Models\Institute;
use App\Models\InstituteBankInformation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InstituteBankInformation>
 */
class InstituteBankInformationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'institute_id' => Institute::factory(),
            'bank_name' => fake()->randomElement(['Sonali Bank', 'DBBL', 'BRAC Bank', 'Dutch-Bangla']),
            'branch_name' => fake()->city().' Branch',
            'account_holder' => fake()->name(),
            'account_number' => fake()->numerify('################'),
            'routing_number' => fake()->numerify('#########'),
        ];
    }
}
