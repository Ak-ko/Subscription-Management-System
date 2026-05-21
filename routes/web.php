<?php

use App\Livewire\Platforms\Index as PlatformsIndex;
use App\Livewire\Platforms\Show as PlatformsShow;
use App\Livewire\Subscriptions\Index as SubscriptionsIndex;
use App\Livewire\Subscriptions\Show as SubscriptionsShow;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('subscriptions.index');
    }

    return redirect()->route('login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('platforms', PlatformsIndex::class)->name('platforms.index');
    Route::livewire('platforms/{platform}', PlatformsShow::class)->name('platforms.show');

    Route::livewire('subscriptions', SubscriptionsIndex::class)->name('subscriptions.index');
    Route::livewire('subscriptions/{subscription}', SubscriptionsShow::class)->name('subscriptions.show');
});

require __DIR__.'/settings.php';
