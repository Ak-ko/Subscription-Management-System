<x-layouts::app.sidebar :title="$title ?? null">
    <flux:main class="!bg-zinc-50/80 dark:!bg-zinc-950">
        <div class="page-enter mx-auto w-full max-w-7xl space-y-6 p-6 lg:p-8">
            {{ $slot }}
        </div>
    </flux:main>
</x-layouts::app.sidebar>
