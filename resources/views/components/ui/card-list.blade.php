@props([
    'paginator' => null,
])

<div {{ $attributes->class(['ui-card-list']) }}>
    {{ $slot }}
</div>

@if ($paginator)
    <flux:pagination :paginator="$paginator" class="ui-card-list-pagination" />
@endif
