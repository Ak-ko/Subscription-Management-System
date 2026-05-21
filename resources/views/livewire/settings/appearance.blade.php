<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading class="sr-only">{{ __('Appearance settings') }}</flux:heading>

    <x-settings.layout :heading="__('Appearance')" :subheading="__('Update the appearance settings for your account')">
        <div x-data="themeSync">
            <flux:radio.group variant="segmented" x-model="$flux.appearance">
                <flux:radio value="light" icon="sun" @click="setTheme('light')">{{ __('Light') }}</flux:radio>
                <flux:radio value="dark" icon="moon" @click="setTheme('dark')">{{ __('Dark') }}</flux:radio>
                <flux:radio value="system" icon="computer-desktop" @click="setTheme('system')">{{ __('System') }}</flux:radio>
            </flux:radio.group>
        </div>
    </x-settings.layout>
</section>
