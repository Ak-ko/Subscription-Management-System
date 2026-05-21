@props([
    'title',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div class="space-y-1">
        <flux:heading size="xl" class="tracking-tight text-zinc-900 dark:text-white">{{ $title }}</flux:heading>
        @if ($description)
            <flux:subheading class="text-zinc-500 dark:text-zinc-400">{{ $description }}</flux:subheading>
        @endif
    </div>

    @isset($actions)
        <div class="flex shrink-0 flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>
