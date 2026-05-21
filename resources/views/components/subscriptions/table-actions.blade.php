@props(['subscription'])

<flux:dropdown position="bottom" align="end">
    <flux:button size="sm" variant="ghost" icon="ellipsis-vertical" inset="top bottom" />

    <flux:menu>
        <flux:menu.item icon="arrow-path" wire:click="openNextSubscriptionModal({{ $subscription->id }})"
            :disabled="! $subscription->canRenew()">
            {{ __('Next subscription') }}
        </flux:menu.item>

        <flux:menu.separator />

        <flux:menu.item icon="eye" :href="route('subscriptions.show', $subscription)" wire:navigate>
            {{ __('View') }}
        </flux:menu.item>

        <flux:menu.item icon="pencil-square" wire:click="openEditModal({{ $subscription->id }})">
            {{ __('Edit') }}
        </flux:menu.item>

        <flux:menu.separator />

        <flux:menu.item icon="trash" variant="danger" wire:click="confirmDelete({{ $subscription->id }})">
            {{ __('Delete') }}
        </flux:menu.item>
    </flux:menu>
</flux:dropdown>
