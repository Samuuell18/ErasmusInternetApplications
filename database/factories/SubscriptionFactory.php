<?php

namespace Database\Factories;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subscription>
 */
class SubscriptionFactory extends Factory
{
    /**
     * Real subscription services with typical pricing
     */
    private static array $subscriptions = [
        // Streaming
        ['name' => 'Netflix Premium', 'cost' => 15.99, 'category' => 'Streaming'],
        ['name' => 'Spotify Premium', 'cost' => 11.99, 'category' => 'Streaming'],
        ['name' => 'Disney+', 'cost' => 10.99, 'category' => 'Streaming'],
        ['name' => 'Amazon Prime Video', 'cost' => 14.99, 'category' => 'Streaming'],
        ['name' => 'Apple TV+', 'cost' => 9.99, 'category' => 'Streaming'],
        ['name' => 'HBO Max', 'cost' => 19.99, 'category' => 'Streaming'],
        ['name' => 'Hulu', 'cost' => 7.99, 'category' => 'Streaming'],
        ['name' => 'YouTube Premium', 'cost' => 13.99, 'category' => 'Streaming'],
        
        // Cloud Storage
        ['name' => 'Google Drive Pro', 'cost' => 9.99, 'category' => 'Cloud Storage'],
        ['name' => 'OneDrive 100GB', 'cost' => 1.99, 'category' => 'Cloud Storage'],
        ['name' => 'iCloud+ 200GB', 'cost' => 2.99, 'category' => 'Cloud Storage'],
        ['name' => 'Dropbox Plus', 'cost' => 11.99, 'category' => 'Cloud Storage'],
        
        // Productivity
        ['name' => 'Microsoft 365', 'cost' => 6.99, 'category' => 'Productivity'],
        ['name' => 'Adobe Creative Cloud', 'cost' => 54.99, 'category' => 'Productivity'],
        ['name' => 'Notion Plus', 'cost' => 10.00, 'category' => 'Productivity'],
        ['name' => 'Slack Pro', 'cost' => 12.50, 'category' => 'Productivity'],
        ['name' => 'Grammarly Premium', 'cost' => 12.00, 'category' => 'Productivity'],
        
        // Development
        ['name' => 'GitHub Pro', 'cost' => 4.00, 'category' => 'Development'],
        ['name' => 'JetBrains IntelliJ', 'cost' => 19.90, 'category' => 'Development'],
        ['name' => 'CodeSignal Premium', 'cost' => 29.00, 'category' => 'Development'],
        
        // Design
        ['name' => 'Figma Professional', 'cost' => 12.00, 'category' => 'Design'],
        ['name' => 'Canva Pro', 'cost' => 14.99, 'category' => 'Design'],
        ['name' => 'Adobe Illustrator', 'cost' => 24.49, 'category' => 'Design'],
        
        // Fitness
        ['name' => 'Gym Membership', 'cost' => 49.99, 'category' => 'Fitness'],
        ['name' => 'Peloton', 'cost' => 44.00, 'category' => 'Fitness'],
        ['name' => 'MyFitnessPal Premium', 'cost' => 9.99, 'category' => 'Fitness'],
        ['name' => 'Strava Premium', 'cost' => 6.99, 'category' => 'Fitness'],
        
        // Learning
        ['name' => 'Udemy Subscription', 'cost' => 14.99, 'category' => 'Learning'],
        ['name' => 'Coursera Plus', 'cost' => 59.00, 'category' => 'Learning'],
        ['name' => 'LinkedIn Learning', 'cost' => 39.99, 'category' => 'Learning'],
        
        // VPN/Security
        ['name' => 'ExpressVPN', 'cost' => 12.95, 'category' => 'Security'],
        ['name' => 'NordVPN', 'cost' => 3.99, 'category' => 'Security'],
        ['name' => '1Password', 'cost' => 4.99, 'category' => 'Security'],
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subscription = fake()->randomElement(self::$subscriptions);
        
        return [
            'user_id' => User::factory(),
            'name' => $subscription['name'],
            'cost' => $subscription['cost'],
            'renewal_date' => fake()->dateTimeBetween('now', '+1 year'),
            'renewal_period' => fake()->randomElement(['weekly', 'monthly', 'quarterly', 'yearly']),
            'status' => fake()->randomElement(['active', 'paused', 'cancelled']),
            'category' => $subscription['category'],
        ];
    }

    /**
     * Indicate that the subscription should be active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    /**
     * Indicate that the subscription should be paused.
     */
    public function paused(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'paused',
        ]);
    }

    /**
     * Indicate that the subscription should be cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
        ]);
    }
}

