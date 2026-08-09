<?php

namespace Database\Factories;

use App\Models\Trainer;
use App\Models\TrainerBankInformation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainerBankInformation>
 */
class TrainerBankInformationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'trainer_id' => Trainer::factory(),
            'account_holder' => fake()->name(),
            'bank_name' => fake()->randomElement(['Sonali Bank', 'DBBL', 'BRAC Bank', 'Dutch-Bangla']),
            'account_number' => fake()->numerify('################'),
            'routing_number' => fake()->numerify('#########'),
            'branch_name' => fake()->city().' Branch',
        ];
    }
}
