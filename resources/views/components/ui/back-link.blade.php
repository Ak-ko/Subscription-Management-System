@props([
    'href',
    'label',
])

<flux:button
    :href="$href"
    variant="ghost"
    icon="arrow-left"
    wire:navigate
    {{ $attributes->class(['-ms-2 w-fit transition-colors duration-200']) }}
>
    {{ $label }}
</flux:button>
