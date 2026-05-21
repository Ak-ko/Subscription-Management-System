<?php

use App\Livewire\Platforms\Index;
use App\Models\Platform;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('guests cannot access platform management', function () {
    $this->get(route('platforms.index'))
        ->assertRedirect(route('login'));
});

test('authenticated users can view platform management', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('platforms.index'))
        ->assertOk()
        ->assertSeeLivewire(Index::class);
});

test('platform logos are compressed and stored as webp', function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create());

    Livewire::test(Index::class)
        ->call('openCreateModal')
        ->set('name', 'Netflix')
        ->set('logoFile', UploadedFile::fake()->image('logo.png', 900, 900))
        ->call('save')
        ->assertHasNoErrors();

    $platform = Platform::query()->first();

    expect($platform->logo)->toEndWith('.webp');
    Storage::disk('public')->assertExists($platform->logo);
});

test('svg platform logos are stored without webp conversion', function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create());

    Livewire::test(Index::class)
        ->call('openCreateModal')
        ->set('name', 'Figma')
        ->set('logoFile', UploadedFile::fake()->create('logo.svg', 10, 'image/svg+xml'))
        ->call('save')
        ->assertHasNoErrors();

    $platform = Platform::query()->first();

    expect($platform->logo)->toEndWith('.svg');
    Storage::disk('public')->assertExists($platform->logo);
});

test('users can create a platform', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(Index::class)
        ->call('openCreateModal')
        ->set('name', 'Netflix')
        ->set('link', 'https://netflix.com')
        ->call('save')
        ->assertHasNoErrors();

    $platform = Platform::query()->first();

    expect($platform)->not->toBeNull()
        ->and($platform->name)->toBe('Netflix')
        ->and($platform->slug)->toBe('netflix')
        ->and($platform->link)->toBe('https://netflix.com');
});

test('users can update a platform', function () {
    $this->actingAs(User::factory()->create());

    $platform = Platform::factory()->create([
        'name' => 'Spotify',
        'slug' => 'spotify',
    ]);

    Livewire::test(Index::class)
        ->call('openEditModal', $platform->id)
        ->set('name', 'Spotify Premium')
        ->set('link', 'https://spotify.com')
        ->call('save')
        ->assertHasNoErrors();

    $platform->refresh();

    expect($platform->name)->toBe('Spotify Premium')
        ->and($platform->slug)->toBe('spotify-premium')
        ->and($platform->link)->toBe('https://spotify.com');
});

test('users can soft delete a platform', function () {
    $this->actingAs(User::factory()->create());

    $platform = Platform::factory()->create();

    Livewire::test(Index::class)
        ->call('confirmDelete', $platform->id)
        ->call('delete')
        ->assertHasNoErrors();

    expect(Platform::find($platform->id))->toBeNull()
        ->and(Platform::onlyTrashed()->find($platform->id))->not->toBeNull();
});

test('users can restore a soft deleted platform', function () {
    $this->actingAs(User::factory()->create());

    $platform = Platform::factory()->create();
    $platform->delete();

    Livewire::test(Index::class)
        ->set('showTrashed', true)
        ->call('restore', $platform->id)
        ->assertHasNoErrors();

    expect(Platform::find($platform->id))->not->toBeNull();
});

test('duplicate platform names generate unique slugs', function () {
    $this->actingAs(User::factory()->create());

    Platform::factory()->create(['name' => 'Netflix', 'slug' => 'netflix']);

    Livewire::test(Index::class)
        ->call('openCreateModal')
        ->set('name', 'Netflix')
        ->call('save')
        ->assertHasNoErrors();

    $duplicate = Platform::query()->orderByDesc('id')->first();

    expect($duplicate->slug)->not->toBe('netflix')
        ->and($duplicate->slug)->toMatch('/^netflix-[a-z0-9]{6}$/');
});

test('subscriptions keep working when their platform is soft deleted', function () {
    $user = User::factory()->create();
    $platform = Platform::factory()->create(['name' => 'Retired Service']);
    $subscription = Subscription::factory()->create([
        'platform_id' => $platform->id,
        'user_id' => $user->id,
    ]);

    $platform->delete();

    $subscription->refresh();

    expect($subscription->platform)->not->toBeNull()
        ->and($subscription->platform->name)->toBe('Retired Service')
        ->and($subscription->platform->trashed())->toBeTrue();

    $this->actingAs($user)
        ->get(route('subscriptions.show', $subscription))
        ->assertOk()
        ->assertSee('Retired Service')
        ->assertSee('Deleted');

    Livewire::test(App\Livewire\Subscriptions\Index::class)
        ->call('openEditModal', $subscription->id)
        ->assertSet('platform_id', $platform->id)
        ->set('paid_amount', '99.00')
        ->call('save')
        ->assertHasNoErrors();

    expect($subscription->fresh()->paid_amount)->toBe('99.00');
});

test('deleted platforms are hidden from the default list', function () {
    $this->actingAs(User::factory()->create());

    $active = Platform::factory()->create(['name' => 'Active Platform']);
    $deleted = Platform::factory()->create(['name' => 'Deleted Platform']);
    $deleted->delete();

    Livewire::test(Index::class)
        ->assertSee('Active Platform')
        ->assertDontSee('Deleted Platform');
});
