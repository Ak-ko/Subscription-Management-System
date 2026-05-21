<x-ui.panel :title="__('Search & filters')" :description="__('Find platforms or review deleted items')">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
        <div class="flex-1">
            <flux:input
                wire:model.live.debounce.300ms="search"
                icon="magnifying-glass"
                :label="__('Search')"
                :placeholder="__('Search by name or slug...')"
            />
        </div>

        <flux:switch wire:model.live="showTrashed" :label="__('Show deleted')" class="shrink-0" />
    </div>
</x-ui.panel>
