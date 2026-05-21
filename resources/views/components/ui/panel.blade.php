@props([
    'title' => null,
    'description' => null,
    'padding' => true,
])

<div {{ $attributes->class(['ui-panel']) }}>
    @if ($title || isset($header))
        <div class="ui-panel-header">
            @isset($header)
                {{ $header }}
            @else
                <div>
                    <flux:heading size="lg" class="text-zinc-900 dark:text-white">{{ $title }}</flux:heading>
                    @if ($description)
                        <flux:text class="mt-0.5 text-zinc-500 dark:text-zinc-400">{{ $description }}</flux:text>
                    @endif
                </div>
            @endisset

            @isset($actions)
                <div class="flex items-center gap-2">
                    {{ $actions }}
                </div>
            @endisset
        </div>
    @endif

    <div @class(['ui-panel-body' => $padding])>
        {{ $slot }}
    </div>
</div>
