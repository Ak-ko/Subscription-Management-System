@props([
    'stats',
])

<div class="grid gap-4 lg:grid-cols-2">
    <x-ui.panel :title="__('Spending by platform')" class="h-full">
        <div class="space-y-4">
            @forelse ($stats['platform_spending'] as $item)
                <div class="group">
                    <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                        <flux:text class="font-medium text-zinc-700 dark:text-zinc-300">{{ $item['label'] }}</flux:text>
                        <span class="shrink-0 font-semibold text-zinc-900 transition-colors duration-200 group-hover:text-indigo-600 dark:text-white dark:group-hover:text-indigo-400">
                            {{ \App\Support\Money::format($item['value']) }}
                            <span class="font-normal text-zinc-500">({{ $item['percentage'] }}%)</span>
                        </span>
                    </div>
                    <div class="h-2.5 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800">
                        <div
                            class="h-full rounded-full bg-linear-to-r from-indigo-500 to-indigo-600 transition-all duration-500 ease-out"
                            style="width: {{ max($item['percentage'], 4) }}%"
                        ></div>
                    </div>
                </div>
            @empty
                <x-ui.empty-state :message="__('No data for the selected filters.')" icon="chart-bar" class="!py-8" />
            @endforelse
        </div>
    </x-ui.panel>

    <x-ui.panel :title="__('Daily subscriptions')" class="h-full">
        <div class="flex h-52 items-end gap-1.5 overflow-x-auto pb-2">
            @forelse ($stats['daily_trend'] as $item)
                <div class="flex min-w-9 flex-1 flex-col items-center justify-end gap-1.5">
                    <flux:text class="text-xs font-medium text-zinc-500">{{ $item['count'] }}</flux:text>
                    <div
                        class="w-full min-h-1 rounded-t-lg bg-linear-to-t from-emerald-600 to-emerald-400 shadow-sm transition-all duration-500 ease-out hover:from-emerald-500 hover:to-emerald-300"
                        style="height: {{ max($item['percentage'], 6) }}%"
                        title="{{ $item['label'] }}: {{ $item['count'] }} {{ __('subscriptions') }}, {{ \App\Support\Money::format($item['amount']) }}"
                    ></div>
                    <flux:text class="text-[10px] text-zinc-500">{{ $item['label'] }}</flux:text>
                </div>
            @empty
                <x-ui.empty-state :message="__('No data for the selected filters.')" icon="calendar-days" class="!py-8 w-full" />
            @endforelse
        </div>
    </x-ui.panel>
</div>
