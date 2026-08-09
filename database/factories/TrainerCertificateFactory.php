<?php

namespace Database\Factories;

use App\Models\Trainer;
use App\Models\TrainerCertificate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainerCertificate>
 */
class TrainerCertificateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'trainer_id' => Trainer::factory(),
            'certificate_name' => fake()->words(3, true),
            'file_path' => null,
        ];
    }
}
