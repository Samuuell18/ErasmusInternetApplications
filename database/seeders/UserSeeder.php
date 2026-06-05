<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Subscription;
use App\Models\BankAccount;
use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Create regular user
        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // Create sample bank accounts for the user
        $bankAccount = BankAccount::create([
            'user_id' => $user->id,
            'name' => 'Main Checking Account',
        ]);

        $savingsAccount = BankAccount::create([
            'user_id' => $user->id,
            'name' => 'Savings Account',
        ]);

        // Create sample subscriptions for the regular user
        $subscriptions = [
            [
                'name' => 'Netflix',
                'cost' => 15.99,
                'category' => 'Streaming',
                'renewal_period' => 'monthly',
                'status' => 'active',
            ],
            [
                'name' => 'Spotify',
                'cost' => 10.99,
                'category' => 'Streaming',
                'renewal_period' => 'monthly',
                'status' => 'active',
            ],
            [
                'name' => 'GitHub Pro',
                'cost' => 4.00,
                'category' => 'Tools',
                'renewal_period' => 'monthly',
                'status' => 'active',
            ],
            [
                'name' => 'Adobe Creative Cloud',
                'cost' => 54.99,
                'category' => 'SaaS',
                'renewal_period' => 'monthly',
                'status' => 'active',
            ],
            [
                'name' => 'Canva Pro',
                'cost' => 12.99,
                'category' => 'Design',
                'renewal_period' => 'monthly',
                'status' => 'paused',
            ],
        ];

        $createdSubscriptions = [];
        foreach ($subscriptions as $subscription) {
            $subscription['user_id'] = $user->id;
            $subscription['renewal_date'] = now()->addMonth();
            $createdSubscriptions[] = Subscription::create($subscription);
        }

        // Create sample transactions for each subscription
        foreach ($createdSubscriptions as $subscription) {
            for ($i = 0; $i < 3; $i++) {
                Transaction::create([
                    'user_id' => $user->id,
                    'subscription_id' => $subscription->id,
                    'bank_account_id' => $bankAccount->id,
                    'amount' => $subscription->cost,
                    'date' => now()->subMonths($i),
                    'description' => "Payment for {$subscription->name}",
                ]);
            }
        }

        // Create some transactions without subscriptions
        Transaction::create([
            'user_id' => $user->id,
            'bank_account_id' => $savingsAccount->id,
            'amount' => 100.00,
            'date' => now(),
            'description' => 'Transfer to savings',
        ]);

        // Create additional users for admin testing
        User::factory(10)->create();

        // Create subscriptions for the additional users
        User::where('role', 'user')->get()->each(function ($testUser) {
            for ($i = 0; $i < 3; $i++) {
                Subscription::factory()
                    ->for($testUser)
                    ->create();
            }
        });
    }
}
