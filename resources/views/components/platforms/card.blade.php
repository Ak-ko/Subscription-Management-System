@props(['platform', 'showTrashed' => false])

<article class="ui-card-list-item">
    <div class="flex items-start gap-4">
        @if ($platform->logo_url)
            <img src="{{ $platform->logo_url }}" alt="{{ $platform->name }}"
                class="size-14 shrink-0 rounded-xl border border-zinc-200 object-cover shadow-sm dark:border-zinc-700" />
        @else
            <div
                class="flex size-14 shrink-0 items-center justify-center rounded-xl bg-linear-to-br from-indigo-100 to-indigo-50 text-lg font-semibold text-indigo-700 dark:from-indigo-500/20 dark:to-indigo-500/5 dark:text-indigo-300">
                {{ strtoupper(substr($platform->name, 0, 1)) }}
            </div>
        @endif

        <div class="min-w-0 flex-1 space-y-2">
            <div class="flex items-start justify-between gap-2">
                <flux:link :href="route('platforms.show', $platform)" wire:navigate class="text-base font-semibold">
                    {{ $platform->name }}
                </flux:link>

                <x-platforms.table-actions :platform="$platform" :show-trashed="$showTrashed" />
            </div>

            <flux:badge size="sm" color="zinc">{{ $platform->slug }}</flux:badge>

            @if ($platform->link)
                <flux:link :href="$platform->link" target="_blank" class="block truncate text-sm">
                    {{ $platform->link }}
                </flux:link>
            @endif
        </div>
    </div>
</article>
