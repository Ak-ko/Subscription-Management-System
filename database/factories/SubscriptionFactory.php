<?php

namespace Database\Factories;

use App\Enums\SubscribeConcurrency;
use App\Models\Platform;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subscription>
 */
class SubscriptionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subscribedAt = fake()->dateTimeBetween('-1 year', 'now');

        return [
            'user_id' => User::factory(),
            'platform_id' => Platform::factory(),
            'paid_amount' => fake()->randomFloat(2, 1, 999),
            'currency' => 'MYR',
            'subscribed_at' => $subscribedAt,
            'paid_at' => fake()->optional()->dateTimeBetween($subscribedAt, 'now'),
            'next_subscribed_at' => fake()->optional()->dateTimeBetween($subscribedAt, '+1 year'),
            'attachment' => null,
            'subscribe_concurrency' => fake()->randomElement(SubscribeConcurrency::cases()),
        ];
    }
}
