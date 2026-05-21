<?php

use App\Enums\SubscribeConcurrency;
use App\Models\Platform;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('subscription models can be created with relationships', function () {
    $user = User::factory()->create();
    $platform = Platform::factory()->create([
        'name' => 'Netflix',
        'slug' => 'netflix',
        'link' => 'https://netflix.com',
    ]);

    $subscription = Subscription::factory()->create([
        'user_id' => $user->id,
        'platform_id' => $platform->id,
        'paid_amount' => 15.99,
        'currency' => 'USD',
        'subscribed_at' => now(),
        'next_subscribed_at' => now()->addMonth(),
        'attachment' => 'invoices/netflix-may.pdf',
        'subscribe_concurrency' => SubscribeConcurrency::Monthly,
    ]);

    expect($subscription->user->is($user))->toBeTrue()
        ->and($subscription->platform->is($platform))->toBeTrue()
        ->and($subscription->subscribe_concurrency)->toBe(SubscribeConcurrency::Monthly)
        ->and($subscription->currency)->toBe('USD')
        ->and($subscription->paid_amount)->toBe('15.99')
        ->and($user->subscriptions)->toHaveCount(1)
        ->and($platform->subscriptions)->toHaveCount(1);
});

test('subscribe concurrency enum stores string values', function () {
    expect(SubscribeConcurrency::Yearly->value)->toBe('yearly')
        ->and(SubscribeConcurrency::Onetime->value)->toBe('onetime');
});
