<div class="flex items-start gap-8 max-md:flex-col">
    <x-ui.panel class="w-full shrink-0 md:w-56" :padding="false">
        <div class="p-3">
            <flux:navlist aria-label="{{ __('Settings') }}">
                <flux:navlist.item :href="route('profile.edit')" wire:navigate>{{ __('Profile') }}</flux:navlist.item>
                <flux:navlist.item :href="route('security.edit')" wire:navigate>{{ __('Security') }}</flux:navlist.item>
                <flux:navlist.item :href="route('appearance.edit')" wire:navigate>{{ __('Appearance') }}</flux:navlist.item>
            </flux:navlist>
        </div>
    </x-ui.panel>

    <x-ui.panel class="min-w-0 flex-1">
        <x-slot name="header">
            <div>
                <flux:heading size="lg" class="text-zinc-900 dark:text-white">{{ $heading ?? '' }}</flux:heading>
                <flux:subheading class="text-zinc-500 dark:text-zinc-400">{{ $subheading ?? '' }}</flux:subheading>
            </div>
        </x-slot>

        <div class="w-full max-w-lg">
            {{ $slot }}
        </div>
    </x-ui.panel>
</div>
