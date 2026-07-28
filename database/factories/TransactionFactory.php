<?php

namespace Database\Factories;

use App\Models\Store;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'store_id' => Store::factory(),
            'user_id' => User::factory(),
            'invoice_number' => 'INV-'.now()->format('YmdHis').'-'.$this->faker->unique()->numberBetween(1000, 9999),
            'total_amount' => $this->faker->numberBetween(10, 500) * 1000,
            'payment_method' => $this->faker->randomElement(['cash', 'qris', 'debit']),
        ];
    }
}
