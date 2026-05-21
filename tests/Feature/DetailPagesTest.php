<?php

use App\Livewire\Platforms\Show as PlatformsShow;
use App\Livewire\Subscriptions\Show as SubscriptionsShow;
use App\Models\Platform;
use App\Models\Subscription;
use App\Models\User;

test('guests cannot view platform details', function () {
    $platform = Platform::factory()->create();

    $this->get(route('platforms.show', $platform))
        ->assertRedirect(route('login'));
});

test('authenticated users can view platform details with latest subscriptions', function () {
    $user = User::factory()->create();
    $platform = Platform::factory()->create(['name' => 'Netflix']);
    Subscription::factory()->create([
        'platform_id' => $platform->id,
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->get(route('platforms.show', $platform))
        ->assertOk()
        ->assertSeeLivewire(PlatformsShow::class)
        ->assertSee('Netflix')
        ->assertSee('Latest subscriptions')
        ->assertSee($user->name);
});

test('guests cannot view subscription details', function () {
    $subscription = Subscription::factory()->create();

    $this->get(route('subscriptions.show', $subscription))
        ->assertRedirect(route('login'));
});

test('authenticated users can view subscription details', function () {
    $user = User::factory()->create();
    $platform = Platform::factory()->create(['name' => 'Spotify']);
    $subscription = Subscription::factory()->create([
        'platform_id' => $platform->id,
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->get(route('subscriptions.show', $subscription))
        ->assertOk()
        ->assertSeeLivewire(SubscriptionsShow::class)
        ->assertSee('Subscription details')
        ->assertSee('Spotify')
        ->assertSee($user->name)
        ->assertSee('Paid amount')
        ->assertSee('Invoice & attachment');
});
