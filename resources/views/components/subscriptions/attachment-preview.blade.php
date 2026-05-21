@props(['subscription'])

@php
    $url = $subscription->attachment_url;
    $isPdf = $subscription->attachmentIsPdf();
@endphp

<x-ui.panel :title="__('Invoice & attachment')">
    @if ($url)
        <div class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <flux:text class="text-zinc-500 dark:text-zinc-400">
                    {{ $isPdf ? __('PDF document preview') : __('Image attachment preview') }}
                </flux:text>
                <flux:button :href="$url" target="_blank" variant="ghost" icon="arrow-top-right-on-square"
                    size="sm">
                    {{ __('Open in new tab') }}
                </flux:button>
            </div>

            @if ($isPdf)
                <div
                    class="overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
                    <iframe src="{{ $url }}#toolbar=1&navpanes=0" title="{{ __('Invoice preview') }}"
                        class="h-[min(70vh,42rem)] w-full"></iframe>
                </div>
            @else
                <div
                    class="flex justify-center rounded-xl border border-zinc-200 bg-zinc-100/80 p-6 dark:border-zinc-700 dark:bg-zinc-800/50">
                    <img src="{{ $url }}" alt="{{ __('Attachment preview') }}"
                        class="max-h-[min(70vh,36rem)] w-auto max-w-full rounded-lg border border-zinc-200/80 bg-white shadow-sm dark:border-zinc-600 dark:bg-zinc-900" />
                </div>
            @endif
        </div>
    @else
        <x-ui.empty-state :message="__('No attachment uploaded for this subscription.')" icon="document-text" class="!py-10" />
    @endif
</x-ui.panel>
