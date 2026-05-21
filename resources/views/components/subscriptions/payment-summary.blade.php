@props(['subscription'])

<div class="grid items-start gap-6 lg:grid-cols-12">
    <div class="space-y-4 lg:col-span-4">
        <x-ui.stat-card :label="__('Paid amount')" :value="\App\Support\Money::format($subscription->paid_amount)" icon="banknotes" />

        <div class="flex flex-wrap gap-2">
            <flux:badge size="sm" color="zinc">{{ $subscription->currency }}</flux:badge>
            <flux:badge size="sm" color="zinc">
                {{ ucfirst($subscription->subscribe_concurrency->value) }}
            </flux:badge>
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:col-span-8">
        <x-ui.detail-field :label="__('Subscribed at')" :value="$subscription->subscribed_at->format('M j, Y H:i')" />
        <x-ui.detail-field :label="__('Paid at')" :value="$subscription->paid_at?->format('M j, Y H:i') ?? '—'" />
        @if ($subscription->next_subscribed_at)
            <x-ui.detail-field :label="__('Next billing')" :value="$subscription->next_subscribed_at->format('M j, Y H:i')" />
        @endif
    </div>
</div>
