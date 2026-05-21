@props([
    'fixed' => false,
])

<div
    {{ $attributes->class([
        'flex shrink-0 items-center justify-end',
        'fixed end-4 top-4 z-1 sm:end-6 sm:top-6' => $fixed,
    ]) }}>
    <x-theme.toggle />
</div>
