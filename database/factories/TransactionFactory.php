<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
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
        $types = fake()->randomElement(['credit', 'debit']);
        $amount = $types === 'credit' ? fake()->randomFloat(2, 0, 10000) : fake()->randomFloat(2, -10000, 0);
        return [
            'user_id' => User::inRandomOrder()->first()->id ?? null,
            'amount' => $amount,
            'coin' => fake()->randomElement(['BTC', 'ETH', 'LTC']),
            'transaction_type' => $types,
            'status' => fake()->randomElement(['pending', 'completed', 'failed']),
            'address' => fake()->sha256(),
            'hash' => fake()->sha256(),
            'network' => fake()->randomElement(['pol', 'trx', 'eth']),
            'fee' => fake()->randomFloat(2, 0, 100),
            'created_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'updated_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
