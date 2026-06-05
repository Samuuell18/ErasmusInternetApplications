<?php

namespace Database\Factories;

use App\Models\BankAccount;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BankAccount>
 */
class BankAccountFactory extends Factory
{
    /**
     * Common bank account names
     */
    private static array $accountNames = [
        'Main Checking Account',
        'Savings Account',
        'Emergency Fund',
        'Investment Account',
        'Business Account',
        'Daily Expense Account',
        'PayPal Linked Account',
        'Stripe Account',
        'Travel Fund',
        'Home Savings',
        'Education Fund',
        'Retirement Account',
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
            'name' => fake()->randomElement(self::$accountNames),
        ];
    }
}
