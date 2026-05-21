<section class="w-full page-enter">
    @include('partials.settings-heading')

    <flux:heading class="sr-only">{{ __('Profile settings') }}</flux:heading>

    <x-settings.layout :heading="__('Profile')" :subheading="__('Update your name, username, and email address')">
        <form wire:submit="updateProfileInformation" class="space-y-6">
            <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus autocomplete="name" />

            <flux:input wire:model="username" :label="__('Username')" type="text" required autocomplete="username" />

            <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />

            <div class="flex items-center gap-4 border-t border-zinc-100 pt-5 dark:border-zinc-800">
                <flux:button variant="primary" type="submit" class="transition-transform duration-200 hover:scale-[1.02]">
                    {{ __('Save') }}
                </flux:button>
            </div>
        </form>

        <div class="mt-10 border-t border-zinc-100 pt-8 dark:border-zinc-800">
            <livewire:settings.delete-user-form />
        </div>
    </x-settings.layout>
</section>
