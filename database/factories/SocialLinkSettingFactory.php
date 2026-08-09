<?php

namespace Database\Factories;

use App\Models\SocialLinkSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SocialLinkSetting>
 */
class SocialLinkSettingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'platform' => fake()->unique()->randomElement(['Facebook', 'Twitter', 'LinkedIn', 'YouTube', 'Instagram']),
            'url' => 'https://'.fake()->domainName(),
            'icon' => 'fa-brands fa-'.fake()->word(),
        ];
    }
}
