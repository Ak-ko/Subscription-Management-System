@props(['platforms', 'showTrashed' => false])

<x-ui.panel :title="__('Platforms')" :padding="false" class="mt-1 md:hidden">
    <x-platforms.card-list :platforms="$platforms" :show-trashed="$showTrashed" />
</x-ui.panel>

<x-ui.panel :title="__('Platforms')" :padding="false" class="mt-1 hidden md:block">
    <div class="overflow-hidden">
        <flux:table :paginate="$platforms" container:class="ui-table-container" pagination:class="ui-table-pagination">
            <flux:table.columns>
                <flux:table.column>{{ __('Logo') }}</flux:table.column>
                <flux:table.column>{{ __('Name') }}</flux:table.column>
                <flux:table.column>{{ __('Slug') }}</flux:table.column>
                <flux:table.column>{{ __('Link') }}</flux:table.column>
                <flux:table.column align="end">{{ __('Actions') }}</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($platforms as $platform)
                    <flux:table.row :key="$platform->id">
                        <flux:table.cell>
                            @if ($platform->logo_url)
                                <img src="{{ $platform->logo_url }}" alt="{{ $platform->name }}"
                                    class="size-11 rounded-xl border border-zinc-200 object-cover shadow-sm transition-transform duration-200 hover:scale-105 dark:border-zinc-700" />
                            @else
                                <div
                                    class="flex size-11 items-center justify-center rounded-xl bg-linear-to-br from-indigo-100 to-indigo-50 text-sm font-semibold text-indigo-700 dark:from-indigo-500/20 dark:to-indigo-500/5 dark:text-indigo-300">
                                    {{ strtoupper(substr($platform->name, 0, 1)) }}
                                </div>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell variant="strong">
                            <flux:link :href="route('platforms.show', $platform)" wire:navigate class="font-semibold">
                                {{ $platform->name }}
                            </flux:link>
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" color="zinc">{{ $platform->slug }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            @if ($platform->link)
                                <flux:link :href="$platform->link" target="_blank" class="truncate transition-colors">
                                    {{ str()->limit($platform->link, 40) }}
                                </flux:link>
                            @else
                                <flux:text class="text-zinc-400">—</flux:text>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell align="end">
                            <div class="hidden items-center justify-end gap-1 lg:flex">
                                @if ($showTrashed)
                                    <flux:button size="sm" variant="ghost" icon="arrow-uturn-left"
                                        wire:click="restore({{ $platform->id }})">
                                        {{ __('Restore') }}
                                    </flux:button>
                                @else
                                    <flux:button size="sm" variant="ghost" icon="eye"
                                        :href="route('platforms.show', $platform)" wire:navigate>
                                        {{ __('View') }}
                                    </flux:button>
                                    <flux:button size="sm" variant="ghost" icon="pencil-square"
                                        wire:click="openEditModal({{ $platform->id }})">
                                        {{ __('Edit') }}
                                    </flux:button>
                                    <flux:button size="sm" variant="danger" icon="trash"
                                        wire:click="confirmDelete({{ $platform->id }})">
                                        {{ __('Delete') }}
                                    </flux:button>
                                @endif
                            </div>

                            <div class="lg:hidden">
                                <x-platforms.table-actions :platform="$platform" :show-trashed="$showTrashed" />
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="5">
                            <x-ui.empty-state :message="$showTrashed
                                ? __('No deleted platforms.')
                                : __('No platforms yet. Add your first platform to get started.')" :icon="$showTrashed ? 'archive-box' : 'rectangle-stack'" />
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>
</x-ui.panel>
