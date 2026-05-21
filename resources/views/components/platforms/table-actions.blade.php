@props(['platform', 'showTrashed' => false])

<flux:dropdown position="bottom" align="end">
    <flux:button size="sm" variant="ghost" icon="ellipsis-vertical" inset="top bottom" />

    <flux:menu>
        @if ($showTrashed)
            <flux:menu.item icon="arrow-uturn-left" wire:click="restore({{ $platform->id }})">
                {{ __('Restore') }}
            </flux:menu.item>
        @else
            <flux:menu.item icon="eye" :href="route('platforms.show', $platform)" wire:navigate>
                {{ __('View') }}
            </flux:menu.item>

            <flux:menu.item icon="pencil-square" wire:click="openEditModal({{ $platform->id }})">
                {{ __('Edit') }}
            </flux:menu.item>

            <flux:menu.separator />

            <flux:menu.item icon="trash" variant="danger" wire:click="confirmDelete({{ $platform->id }})">
                {{ __('Delete') }}
            </flux:menu.item>
        @endif
    </flux:menu>
</flux:dropdown>
