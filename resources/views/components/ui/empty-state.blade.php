@props([
    'message',
    'icon' => 'inbox',
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center gap-3 py-12 text-center']) }}>
    <div class="flex size-14 items-center justify-center rounded-2xl bg-zinc-100 text-zinc-400 transition-colors duration-300 dark:bg-zinc-800 dark:text-zinc-500">
        <flux:icon :name="$icon" class="size-7" />
    </div>
    <flux:text class="max-w-sm text-zinc-500 dark:text-zinc-400">{{ $message }}</flux:text>
</div>
