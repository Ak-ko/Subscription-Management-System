<div class="flex h-full w-full flex-1 flex-col gap-6">
    <x-ui.back-link :href="route('subscriptions.index')" :label="__('Back to subscriptions')" />

    <x-ui.page-header :title="__('Subscription details')" :description="__('Payment record for :platform', ['platform' => $subscription->platform->name])" />

    <x-ui.panel :title="__('Payment & billing')">
        <x-subscriptions.payment-summary :subscription="$subscription" />
    </x-ui.panel>

    <x-ui.panel :title="__('Account')">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <x-ui.detail-field :label="__('User')" :value="$subscription->user->name" />
            <x-ui.detail-field :label="__('Username')" :value="$subscription->user->username" />
            <x-ui.detail-field :label="__('Platform')">
                <x-platform.name-link :platform="$subscription->platform" link-class="font-medium" />
            </x-ui.detail-field>
        </div>
    </x-ui.panel>

    <x-subscriptions.attachment-preview :subscription="$subscription" />
</div>
