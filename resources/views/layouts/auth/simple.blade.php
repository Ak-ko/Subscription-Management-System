<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-zinc-50 antialiased dark:bg-zinc-950">
    <div
        class="flex min-h-svh flex-col items-center justify-center gap-6 bg-linear-to-br from-zinc-50 via-white to-indigo-50/30 p-6 md:p-10 dark:from-zinc-950 dark:via-zinc-950 dark:to-indigo-950/20">
        <a href="{{ route('login') }}"
            class="flex flex-col items-center gap-2 font-medium transition-opacity duration-200 hover:opacity-80"
            wire:navigate>
            <x-app-logo-icon class="mb-1 size-10 rounded-xl shadow-sm ring-1 ring-zinc-200 dark:ring-zinc-700" />
            <flux:heading size="lg" class="text-zinc-900 dark:text-white">{{ config('app.name') }}</flux:heading>
        </a>

        <div class="w-full max-w-md">
            {{ $slot }}
        </div>
    </div>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>

</html>
