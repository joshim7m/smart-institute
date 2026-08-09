<?php

namespace Database\Factories;

use App\Models\Trade;
use App\Models\TradeDetail;
use App\Models\Trainer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TradeDetail>
 */
class TradeDetailFactory extends Factory
{
    public function definition(): array
    {
        return [
            'trade_id' => Trade::factory(),
            'trainer_id' => Trainer::factory(),
        ];
    }
}
