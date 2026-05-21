<?php

namespace App\Livewire\Platforms;

use App\Models\Platform;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Platform details')]
class Show extends Component
{
    public Platform $platform;

    public function mount(Platform $platform): void
    {
        $this->platform = $platform;
    }

    public function render(): View
    {
        $subscriptionsQuery = $this->platform->subscriptions();

        return view('livewire.platforms.show', [
            'latestSubscriptions' => $subscriptionsQuery
                ->with(['user', 'platform'])
                ->latest('subscribed_at')
                ->limit(10)
                ->get(),
            'subscriptionCount' => $subscriptionsQuery->count(),
            'totalSpent' => (string) $subscriptionsQuery->sum('paid_amount'),
        ]);
    }
}
