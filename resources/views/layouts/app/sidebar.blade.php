<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-zinc-50 antialiased dark:bg-zinc-950">
    @include('partials.app-layout')

    <flux:sidebar sticky collapsible="mobile"
        class="border-e border-zinc-200/90 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <flux:sidebar.header>
            <x-app-logo :sidebar="true" href="{{ route('subscriptions.index') }}" wire:navigate />
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            <flux:sidebar.group :heading="__('Menu')" class="grid gap-1">
                <flux:sidebar.item icon="credit-card" :href="route('subscriptions.index')"
                    :current="request()->routeIs('subscriptions.*')" wire:navigate>
                    {{ __('Subscriptions') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="rectangle-stack" :href="route('platforms.index')"
                    :current="request()->routeIs('platforms.*')" wire:navigate>
                    {{ __('Platforms') }}
                </flux:sidebar.item>
            </flux:sidebar.group>
        </flux:sidebar.nav>

        <flux:spacer />

        <x-desktop-user-menu class="hidden lg:block border-t border-zinc-100 pt-3 dark:border-zinc-800"
            :name="auth()->user()->name" />
    </flux:sidebar>

    {{ $slot }}

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
    @include('partials.theme-scripts')
</body>

</html>
