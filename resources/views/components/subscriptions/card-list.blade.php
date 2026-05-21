@props([
    'subscriptions',
    'showUser' => true,
    'showPlatform' => true,
    'emptyMessage' => null,
    'emptyIcon' => 'credit-card',
])

@php
    $paginator = $subscriptions instanceof \Illuminate\Contracts\Pagination\Paginator ? $subscriptions : null;
    $emptyMessage ??= __('No subscriptions for the selected filters.');
@endphp

<x-ui.card-list :paginator="$paginator">
    @forelse ($subscriptions as $subscription)
        <x-subscriptions.card :subscription="$subscription" :show-user="$showUser" :show-platform="$showPlatform" />
    @empty
        <div class="ui-card-list-empty">
            <x-ui.empty-state :message="$emptyMessage" :icon="$emptyIcon" />
        </div>
    @endforelse
</x-ui.card-list>
