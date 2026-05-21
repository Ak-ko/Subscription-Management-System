@props([
    'label',
    'hint' => null,
    'errorName' => null,
    'loadingTarget' => null,
    'previewUrl' => null,
    'previewAlt' => 'Preview',
    'currentUrl' => null,
    'currentAlt' => 'Current file',
])

<div class="ui-file-zone">
    <flux:label>{{ $label }}</flux:label>

    @if ($currentUrl)
        <a href="{{ $currentUrl }}" target="_blank" class="mb-3 inline-flex items-center gap-2 text-sm font-medium text-indigo-600 transition-colors hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
            <flux:icon name="arrow-top-right-on-square" class="size-4" />
            {{ $currentAlt }}
        </a>
    @endif

    <input
        type="file"
        {{ $attributes->merge(['class' => 'ui-file-input']) }}
    />

    @if ($hint)
        <flux:text class="!mt-2 text-zinc-500 dark:text-zinc-400">{{ $hint }}</flux:text>
    @endif

    @if ($errorName)
        <flux:error :name="$errorName" />
    @endif

    @if ($loadingTarget)
        <div wire:loading wire:target="{{ $loadingTarget }}" class="ui-loading-overlay mt-3">
            <flux:icon name="arrow-path" class="size-4 animate-spin" />
            {{ __('Uploading...') }}
        </div>
    @endif

    @if ($previewUrl)
        <img
            src="{{ $previewUrl }}"
            alt="{{ $previewAlt }}"
            class="mt-4 size-20 rounded-xl border border-zinc-200 object-cover shadow-sm transition-transform duration-300 hover:scale-105 dark:border-zinc-700"
        />
    @endif
</div>
