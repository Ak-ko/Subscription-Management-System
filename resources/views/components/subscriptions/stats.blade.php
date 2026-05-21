@props([
    'stats',
])

<div class="grid gap-4 md:grid-cols-3">
    <x-ui.stat-card
        :label="__('Total spent')"
        :value="\App\Support\Money::format($stats['total_amount'])"
        icon="banknotes"
    />
    <x-ui.stat-card
        :label="__('Subscriptions')"
        :value="number_format($stats['total_subscriptions'])"
        icon="credit-card"
    />
    <x-ui.stat-card
        :label="__('Users subscribing')"
        :value="number_format($stats['subscribing_users'])"
        icon="users"
    />
</div>
