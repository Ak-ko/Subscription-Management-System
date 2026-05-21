<flux:radio.group
    x-data="themeSync"
    variant="segmented"
    x-model="$flux.appearance"
    class="theme-toggle"
    role="group"
    aria-label="{{ __('Theme') }}"
>
    <flux:radio value="light" icon="sun" data-test="theme-toggle-light" @click="setTheme('light')" />
    <flux:radio value="dark" icon="moon" data-test="theme-toggle" @click="setTheme('dark')" />
    <flux:radio value="system" icon="computer-desktop" data-test="theme-toggle-system" @click="setTheme('system')" />
</flux:radio.group>
