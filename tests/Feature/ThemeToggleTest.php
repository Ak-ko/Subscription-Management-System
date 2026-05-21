<?php

use App\Enums\PreferredTheme;
use App\Models\User;

test('login page does not render theme toggle', function () {
    $response = $this->get(route('login'));

    $response->assertOk();

    expect($response->getContent())
        ->not->toContain('data-test="theme-toggle"');
});

test('authenticated app pages render theme toggle and theme scripts after flux', function () {
    $response = $this->actingAs(User::factory()->create())
        ->get(route('subscriptions.index'));

    $response->assertOk();

    $content = $response->getContent();

    expect($content)
        ->toContain('data-test="theme-toggle"')
        ->toContain('theme-toggle')
        ->toContain('data-test="theme-toggle-light"')
        ->toContain('data-test="theme-toggle-system"')
        ->toContain('window.__theme')
        ->toContain('x-model="$flux.appearance"');
});

test('theme cycle persists to database for authenticated users', function () {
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
