<div class="flex h-full w-full flex-1 flex-col gap-6">
    <x-ui.back-link :href="route('platforms.index')" :label="__('Back to platforms')" />

    <x-ui.panel>
        <div class="flex flex-col gap-6 lg:flex-row lg:items-start">
            <div class="shrink-0">
                @if ($platform->logo_url)
                    <img src="{{ $platform->logo_url }}" alt="{{ $platform->name }}"
                        class="size-24 rounded-2xl border border-zinc-200 object-cover shadow-sm dark:border-zinc-700" />
                @else
                    <div
                        class="flex size-24 items-center justify-center rounded-2xl bg-linear-to-br from-indigo-100 to-indigo-50 text-3xl font-semibold text-indigo-700 dark:from-indigo-500/20 dark:to-indigo-500/5 dark:text-indigo-300">
                        {{ strtoupper(substr($platform->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            <div class="min-w-0 flex-1 space-y-4">
                <div>
                    <flux:heading size="xl" class="text-zinc-900 dark:text-white">{{ $platform->name }}
                    </flux:heading>
                    <flux:subheading class="mt-1 text-zinc-500 dark:text-zinc-400">
                        {{ __('Platform overview and recent subscription activity') }}
                    </flux:subheading>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <x-ui.detail-field :label="__('Slug')" :value="$platform->slug" />
                    <x-ui.detail-field :label="__('Website')">
                        @if ($platform->link)
                            <flux:link :href="$platform->link" target="_blank" class="break-all">
                                {{ $platform->link }}
                            </flux:link>
                        @else
                            —
                        @endif
                    </x-ui.detail-field>
                    <x-ui.detail-field :label="__('Total subscriptions')" :value="number_format($subscriptionCount)" />
                </div>
            </div>

            <div class="shrink-0 lg:text-end">
                <flux:text class="text-xs font-medium tracking-wide text-zinc-500 uppercase dark:text-zinc-400">
                    {{ __('Total spent') }}
                </flux:text>
                <flux:heading size="xl" class="mt-1 text-indigo-600 dark:text-indigo-400">
                    {{ \App\Support\Money::format($totalSpent) }}
                </flux:heading>
            </div>
        </div>
    </x-ui.panel>

    <x-ui.panel :title="__('Latest subscriptions')" :description="__('The 10 most recent subscriptions for this platform')" :padding="false" class="md:hidden">
        <x-subscriptions.card-list :subscriptions="$latestSubscriptions" :show-user="true" :show-platform="false" :empty-message="__('No subscriptions for this platform yet.')" />
    </x-ui.panel>

    <x-ui.panel :title="__('Latest subscriptions')" :description="__('The 10 most recent subscriptions for this platform')" :padding="false" class="hidden md:block">
        <div class="overflow-hidden">
            <flux:table container:class="ui-table-container">
                <flux:table.columns>
                    <flux:table.column>{{ __('User') }}</flux:table.column>
                    <flux:table.column>{{ __('Subscribed at') }}</flux:table.column>
                    <flux:table.column>{{ __('Paid amount') }}</flux:table.column>
                    <flux:table.column>{{ __('Cycle') }}</flux:table.column>
                    <flux:table.column align="end">{{ __('Actions') }}</flux:table.column>
                </flux:table.columns>

                <flux:table.rows>
                    @forelse ($latestSubscriptions as $subscription)
                        <flux:table.row :key="$subscription->id">
                            <flux:table.cell variant="strong">{{ $subscription->user->name }}</flux:table.cell>
                            <flux:table.cell>{{ $subscription->subscribed_at->format('M j, Y H:i') }}</flux:table.cell>
                            <flux:table.cell>
                                <span class="font-semibold text-zinc-900 dark:text-white">
                                    {{ \App\Support\Money::format($subscription->paid_amount) }}
                                </span>
                            </flux:table.cell>
                            <flux:table.cell>
                                <flux:badge size="sm" color="zinc">
                                    {{ ucfirst($subscription->subscribe_concurrency->value) }}
                                </flux:badge>
                            </flux:table.cell>
                            <flux:table.cell align="end">
                                <flux:button size="sm" variant="ghost" icon="eye"
                                    :href="route('subscriptions.show', $subscription)" wire:navigate>
                                    {{ __('View') }}
                                </flux:button>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="5">
                                <x-ui.empty-state :message="__('No subscriptions for this platform yet.')" icon="credit-card" />
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </x-ui.panel>
</div>
