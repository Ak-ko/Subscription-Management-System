@props([
    'label',
    'value',
    'icon' => 'chart-bar',
])

<div {{ $attributes->class(['group ui-stat-card']) }}>
    <div class="absolute inset-y-0 start-0 w-1 bg-linear-to-b from-indigo-500 to-indigo-700 opacity-80"></div>

    <div class="flex items-start justify-between gap-4 ps-2">
        <div class="min-w-0 space-y-2">
            <flux:text class="text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ $label }}</flux:text>
            <flux:heading size="xl" class="tracking-tight text-zinc-900 dark:text-white">{{ $value }}</flux:heading>
        </div>

        <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 transition-transform duration-300 group-hover:scale-105 dark:bg-indigo-500/15 dark:text-indigo-400">
            <flux:icon :name="$icon" class="size-5" />
        </div>
    </div>
</div>
