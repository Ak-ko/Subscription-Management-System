@props([
    'platforms',
    'showTrashed' => false,
])

<x-ui.card-list :paginator="$platforms">
    @forelse ($platforms as $platform)
        <x-platforms.card :platform="$platform" :show-trashed="$showTrashed" />
    @empty
        <div class="ui-card-list-empty">
            <x-ui.empty-state
                :message="$showTrashed ? __('No deleted platforms.') : __('No platforms yet. Add your first platform to get started.')"
                :icon="$showTrashed ? 'archive-box' : 'rectangle-stack'"
            />
        </div>
    @endforelse
</x-ui.card-list>
