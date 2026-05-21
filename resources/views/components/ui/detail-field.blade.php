@props([
    'label',
    'value' => null,
])

<div {{ $attributes->class(['space-y-1']) }}>
    <flux:text class="text-xs font-medium tracking-wide text-zinc-500 uppercase dark:text-zinc-400">
        {{ $label }}
    </flux:text>
    <div class="text-sm font-medium text-zinc-900 dark:text-white">
        @if (trim($slot) !== '')
            {{ $slot }}
        @else
            {{ $value ?? '—' }}
        @endif
    </div>
</div>
