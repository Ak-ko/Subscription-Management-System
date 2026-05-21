<?php

namespace App\Livewire\Subscriptions;

use App\Models\Subscription;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Subscription details')]
class Show extends Component
{
    public Subscription $subscription;

    public function mount(Subscription $subscription): void
    {
        $this->subscription = $subscription->load(['user', 'platform']);
    }

    public function render(): View
    {
        return view('livewire.subscriptions.show');
    }
}
