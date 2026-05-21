@props([
    'subscription',
    'showUser' => true,
    'showPlatform' => true,
])

<article class="ui-card-list-item">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0 flex-1 space-y-2">
            @if ($showPlatform)
                <x-platform.name-link
                    :platform="$subscription->platform"
                    link-class="text-base font-semibold"
                />
            @elseif ($showUser)
                <flux:heading size="lg" class="text-zinc-900 dark:text-white">
                    {{ $subscription->user->name }}
                </flux:heading>
            @endif

            <div class="flex flex-wrap items-center gap-2">
                @if ($showUser && $showPlatform)
                    <flux:badge size="sm" color="zinc">{{ $subscription->user->name }}</flux:badge>
                @endif
                <flux:badge size="sm" color="zinc">
                    {{ ucfirst($subscription->subscribe_concurrency->value) }}
                </flux:badge>
            </div>
        </div>

        <div class="shrink-0 text-end">
            <flux:text class="text-xs font-medium tracking-wide text-zinc-500 uppercase dark:text-zinc-400">
                {{ __('Paid') }}
            </flux:text>
            <flux:heading size="lg" class="text-indigo-600 dark:text-indigo-400">
                {{ \App\Support\Money::format($subscription->paid_amount) }}
            </flux:heading>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-2 gap-4">
        <x-ui.detail-field
            :label="__('Subscribed')"
            :value="$subscription->subscribed_at->format('M j, Y H:i')"
        />
        <x-ui.detail-field
            :label="__('Paid at')"
            :value="$subscription->paid_at?->format('M j, Y H:i') ?? '—'"
        />
        <x-ui.detail-field :label="__('Attachment')">
            @if ($subscription->attachment_url)
                <flux:link :href="$subscription->attachment_url" target="_blank">
                    {{ __('Invoice') }}
                </flux:link>
            @else
                —
            @endif
        </x-ui.detail-field>
    </div>

    <div class="mt-4 flex justify-end border-t border-zinc-100 pt-4 dark:border-zinc-800">
        @if ($showPlatform)
            <x-subscriptions.table-actions :subscription="$subscription" />
        @else
            <flux:button
                size="sm"
                variant="ghost"
                icon="eye"
                :href="route('subscriptions.show', $subscription)"
                wire:navigate
            >
                {{ __('View') }}
            </flux:button>
        @endif
    </div>
</article>
