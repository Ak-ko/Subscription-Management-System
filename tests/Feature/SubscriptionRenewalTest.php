<?php

use App\Enums\SubscribeConcurrency;
use App\Livewire\Subscriptions\Index;
use App\Models\Platform;
use App\Models\Subscription;
use App\Models\User;
use App\Support\SubscriptionRenewal;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

test('monthly renewal suggests the next billing period', function () {
    $subscription = Subscription::factory()->make([
        'subscribed_at' => Carbon::parse('2026-01-15 09:00:00'),
        'next_subscribed_at' => Carbon::parse('2026-02-15 09:00:00'),
        'subscribe_concurrency' => SubscribeConcurrency::Monthly,
        'paid_amount' => 90,
    ]);

    $suggested = SubscriptionRenewal::suggestedFrom($subscription);

    expect($suggested['subscribed_at'])->toBe('2026-03-15T09:00')
        ->and($suggested['subscribe_concurrency'])->toBe('monthly');
});

test('next subscription modal prefills renewal details for monthly subscriptions', function () {
    $user = User::factory()->create();
    $platform = Platform::factory()->create();
    $subscription = Subscription::factory()->create([
        'user_id' => $user->id,
        'platform_id' => $platform->id,
        'subscribed_at' => now()->startOfMonth()->addDays(5),
        'next_subscribed_at' => now()->startOfMonth()->addMonth()->addDays(5),
        'paid_amount' => 45.50,
        'subscribe_concurrency' => SubscribeConcurrency::Monthly,
    ]);

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->call('openNextSubscriptionModal', $subscription->id)
        ->assertSet('isRenewalForm', true)
        ->assertSet('subscriptionUserId', $user->id)
        ->assertSet('platform_id', $platform->id)
        ->assertSet('paid_amount', '45.50')
        ->assertSet('subscribe_concurrency', 'monthly')
        ->assertSet('subscribe_concurrency', 'monthly');
});

test('next subscription creates a new subscription record', function () {
    $user = User::factory()->create();
    $platform = Platform::factory()->create();
    $subscription = Subscription::factory()->create([
        'user_id' => $user->id,
        'platform_id' => $platform->id,
        'subscribed_at' => now()->subMonth(),
        'subscribe_concurrency' => SubscribeConcurrency::Monthly,
        'paid_amount' => 20,
    ]);

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->call('openNextSubscriptionModal', $subscription->id)
        ->set('paid_amount', '25')
        ->call('save')
        ->assertHasNoErrors();

    expect(Subscription::query()->count())->toBe(2);

    $renewal = Subscription::query()->latest('id')->first();

    expect($renewal->paid_amount)->toBe('25.00')
        ->and($renewal->user_id)->toBe($user->id)
        ->and($renewal->platform_id)->toBe($platform->id)
        ->and($renewal->next_subscribed_at)->not->toBeNull();
});

test('one-time subscriptions cannot open next subscription modal', function () {
    $user = User::factory()->create();
    $subscription = Subscription::factory()->create([
        'user_id' => $user->id,
        'subscribe_concurrency' => SubscribeConcurrency::Onetime,
    ]);

    $this->actingAs($user);

    Livewire::test(Index::class)
        ->call('openNextSubscriptionModal', $subscription->id)
        ->assertSet('showFormModal', false);
});
