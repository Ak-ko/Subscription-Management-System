<div class="flex h-full w-full flex-1 flex-col gap-6">
    <x-subscriptions.header />

    <x-subscriptions.filters :users="$users" :platforms="$platforms" />

    <div
        wire:loading.flex
        wire:target="dateFrom, dateTo, userId, platformId, search"
        class="ui-loading-overlay"
    >
        <flux:icon name="arrow-path" class="size-4 animate-spin" />
        {{ __('Updating results...') }}
    </div>

    <div wire:loading.remove wire:target="dateFrom, dateTo, userId, platformId, search" class="space-y-6">
        <x-subscriptions.stats :stats="$stats" />

        <x-subscriptions.charts :stats="$stats" />
    </div>

    <x-subscriptions.table :subscriptions="$subscriptions" :show-user="! $userId" />

    <x-subscriptions.form-modal
        :users="$users"
        :platforms="$platforms"
        :editing-subscription-id="$editingSubscriptionId"
        :is-renewal-form="$isRenewalForm"
        :current-attachment-url="$currentAttachmentUrl"
        :attachment-file="$attachmentFile"
    />

    <x-subscriptions.delete-modal :deleting-subscription-label="$deletingSubscriptionLabel" />
</div>
