@props([
    'deletingSubscriptionLabel' => '',
])

<flux:modal wire:model="showDeleteModal" class="max-w-md">
    <div class="space-y-6">
        <div class="flex items-start gap-4">
            <div class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400">
                <flux:icon name="exclamation-triangle" class="size-6" />
            </div>
            <div class="space-y-1">
                <flux:heading size="lg">{{ __('Delete subscription') }}</flux:heading>
                <flux:text class="text-zinc-500 dark:text-zinc-400">
                    {{ __('Are you sure you want to delete the subscription for :platform?', ['platform' => $deletingSubscriptionLabel]) }}
                </flux:text>
            </div>
        </div>

        <div class="ui-modal-footer !border-t-0 !pt-0">
            <flux:button type="button" variant="ghost" wire:click="$set('showDeleteModal', false)">
                {{ __('Cancel') }}
            </flux:button>
            <flux:button variant="danger" wire:click="delete">
                {{ __('Delete') }}
            </flux:button>
        </div>
    </div>
</flux:modal>
