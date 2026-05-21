@props([
    'showTrashed' => false,
])

<x-ui.page-header
    :title="__('Platforms')"
    :description="__('Manage subscription platforms and branding')"
>
    <x-slot name="actions">
        @unless ($showTrashed)
            <flux:button variant="primary" icon="plus" wire:click="openCreateModal" class="transition-transform duration-200 hover:scale-[1.02]">
                {{ __('Add platform') }}
            </flux:button>
        @endunless
    </x-slot>
</x-ui.page-header>
