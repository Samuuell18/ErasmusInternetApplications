<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Subscription;
use App\Models\BankAccount;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Transaction description templates
     */
    private static array $descriptions = [
        'Monthly subscription payment',
        'Quarterly billing charge',
        'Annual subscription renewal',
        'Payment received',
        'Refund processed',
        'Billing adjustment',
        'Service fee',
        'Subscription upgrade',
        'Trial conversion charge',
        'Invoice payment',
        'Automatic recurring charge',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'subscription_id' => Subscription::factory(),
            'bank_account_id' => BankAccount::factory(),
            'amount' => fake()->randomFloat(2, 0.01, 500),
            'date' => fake()->dateTimeBetween('-1 year', 'now'),
            'description' => fake()->randomElement(self::$descriptions),
        ];
    }

    /**
     * Indicate that the transaction should not have a subscription.
     */
    public function withoutSubscription(): static
    {
        return $this->state(fn (array $attributes) => [
            'subscription_id' => null,
        ]);
    }

    /**
     * Indicate that the transaction should not have a bank account.
     */
    public function withoutBankAccount(): static
    {
        return $this->state(fn (array $attributes) => [
            'bank_account_id' => null,
        ]);
    }
}

