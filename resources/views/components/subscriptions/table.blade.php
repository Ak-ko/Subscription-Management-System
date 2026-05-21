@props(['subscriptions', 'showUser' => true])

<x-ui.panel :title="__('Subscription records')" :padding="false" class="mt-1 md:hidden">
    <x-subscriptions.card-list :subscriptions="$subscriptions" :show-user="$showUser" />
</x-ui.panel>

<x-ui.panel :title="__('Subscription records')" :padding="false" class="mt-1 hidden md:block">
    <div class="overflow-hidden">
        <flux:table
            :paginate="$subscriptions"
            container:class="ui-table-container"
            pagination:class="ui-table-pagination"
        >
            <flux:table.columns>
                @if ($showUser)
                    <flux:table.column>{{ __('User') }}</flux:table.column>
                @endif
                <flux:table.column>{{ __('Platform') }}</flux:table.column>
                <flux:table.column>{{ __('Subscribed at') }}</flux:table.column>
                <flux:table.column>{{ __('Paid amount') }}</flux:table.column>
                <flux:table.column>{{ __('Paid at') }}</flux:table.column>
                <flux:table.column>{{ __('Cycle') }}</flux:table.column>
                <flux:table.column>{{ __('Attachment') }}</flux:table.column>
                <flux:table.column align="end">{{ __('Actions') }}</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($subscriptions as $subscription)
                    <flux:table.row :key="$subscription->id">
                        @if ($showUser)
                            <flux:table.cell variant="strong">{{ $subscription->user->name }}</flux:table.cell>
                        @endif
                        <flux:table.cell variant="strong">
                            <x-platform.name-link :platform="$subscription->platform" />
                        </flux:table.cell>
                        <flux:table.cell>{{ $subscription->subscribed_at->format('M j, Y H:i') }}</flux:table.cell>
                        <flux:table.cell>
                            <span class="font-semibold text-zinc-900 dark:text-white">
                                {{ \App\Support\Money::format($subscription->paid_amount) }}
                            </span>
                        </flux:table.cell>
                        <flux:table.cell>
                            {{ $subscription->paid_at?->format('M j, Y H:i') ?? '—' }}
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" color="zinc">
                                {{ ucfirst($subscription->subscribe_concurrency->value) }}
                            </flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            @if ($subscription->attachment_url)
                                <flux:link :href="$subscription->attachment_url" target="_blank">
                                    {{ __('Invoice') }}
                                </flux:link>
                            @else
                                <flux:text class="text-zinc-400">—</flux:text>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell align="end">
                            <x-subscriptions.table-actions :subscription="$subscription" />
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell :colspan="$showUser ? 8 : 7">
                            <x-ui.empty-state :message="__('No subscriptions for the selected filters.')" icon="credit-card" />
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>
</x-ui.panel>
