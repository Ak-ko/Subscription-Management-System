<?php

use App\Enums\PreferredTheme;
use App\Models\User;

test('guests cannot update theme preference', function () {
    $this->patchJson(route('user.prefer-theme.update'), [
        'prefer_theme' => 'dark',
    ])->assertUnauthorized();
});

test('authenticated users can persist theme preference', function () {
    $user = User::factory()->create([
        'prefer_theme' => PreferredTheme::System,
    ]);

    $this->actingAs($user)
        ->patchJson(route('user.prefer-theme.update'), [
            'prefer_theme' => 'dark',
        ])
        ->assertOk()
        ->assertJson(['prefer_theme' => 'dark']);

    expect($user->fresh()->prefer_theme)->toBe(PreferredTheme::Dark);
});

test('authenticated users can persist multiple theme changes in sequence', function () {
    $user = User::factory()->create([
        'prefer_theme' => PreferredTheme::Light,
    ]);

    $this->actingAs($user)
        ->patchJson(route('user.prefer-theme.update'), ['prefer_theme' => 'dark'])
        ->assertOk();

    $this->actingAs($user)
        ->patchJson(route('user.prefer-theme.update'), ['prefer_theme' => 'system'])
        ->assertOk();

    expect($user->fresh()->prefer_theme)->toBe(PreferredTheme::System);
});

test('theme preference must be a valid enum value', function () {
    $this->actingAs(User::factory()->create())
        ->patchJson(route('user.prefer-theme.update'), [
            'prefer_theme' => 'neon',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('prefer_theme');
});
