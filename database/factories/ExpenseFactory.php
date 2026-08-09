<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'category_id' => ExpenseCategory::factory(),
            'amount' => fake()->randomFloat(2, 100, 50000),
            'expense_date' => fake()->date(),
            'description' => fake()->sentence(),
            'paid_by' => fake()->name(),
        ];
    }
}
