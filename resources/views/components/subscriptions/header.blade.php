<x-ui.page-header
    :title="__('Subscriptions')"
    :description="__('Track payments, billing cycles, and spending across platforms')"
>
    <x-slot name="actions">
        <flux:button variant="ghost" icon="arrow-down-tray" wire:click="export" class="transition-colors duration-200">
            {{ __('Export Excel') }}
        </flux:button>
        <flux:button variant="primary" icon="plus" wire:click="openCreateModal" class="transition-transform duration-200 hover:scale-[1.02]">
            {{ __('Add subscription') }}
        </flux:button>
    </x-slot>
</x-ui.page-header>
