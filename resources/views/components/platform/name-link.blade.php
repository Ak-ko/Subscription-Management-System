@props(['platform', 'linkClass' => 'font-semibold'])

@if ($platform->trashed())
    <span {{ $attributes->class(['inline-flex flex-wrap items-center gap-2']) }}>
        <span class="{{ $linkClass }} text-zinc-900 dark:text-white">{{ $platform->name }}</span>
        <flux:badge size="sm" color="zinc">{{ __('Deleted') }}</flux:badge>
    </span>
@else
    <flux:link :href="route('platforms.show', $platform)" wire:navigate {{ $attributes->class([$linkClass]) }}>
        {{ $platform->name }}
    </flux:link>
@endif
