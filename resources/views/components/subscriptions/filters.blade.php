@props([
    'users',
    'platforms',
])

<x-ui.panel :title="__('Filters')" :description="__('Refine subscriptions by date, user, or platform')">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <flux:input wire:model.live="dateFrom" :label="__('From')" type="date" />
        <flux:input wire:model.live="dateTo" :label="__('To')" type="date" />

        <flux:select wire:model.live="userId" :label="__('User')">
            <flux:select.option value="">{{ __('All users') }}</flux:select.option>
            @foreach ($users as $user)
                <flux:select.option :value="$user->id">{{ $user->name }} ({{ $user->username }})</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model.live="platformId" :label="__('Platform')">
            <flux:select.option value="">{{ __('All platforms') }}</flux:select.option>
            @foreach ($platforms as $platform)
                <flux:select.option :value="$platform->id">{{ $platform->name }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input
            wire:model.live.debounce.300ms="search"
            icon="magnifying-glass"
            :label="__('Search')"
            :placeholder="__('User name or email...')"
        />
    </div>
</x-ui.panel>
