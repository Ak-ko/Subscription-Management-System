@props([
    'editingPlatformId' => null,
    'currentLogoUrl' => null,
    'logoFile' => null,
])

<flux:modal wire:model="showFormModal" class="max-w-xl">
    <form wire:submit="save" class="space-y-6">
        <div class="space-y-1 border-b border-zinc-100 pb-5 dark:border-zinc-800">
            <flux:heading size="lg" class="text-zinc-900 dark:text-white">
                {{ $editingPlatformId ? __('Edit platform') : __('Add platform') }}
            </flux:heading>
            <flux:text class="text-zinc-500 dark:text-zinc-400">
                {{ __('Platform details appear across subscriptions and reports.') }}
            </flux:text>
        </div>

        <div class="ui-modal-section">
            <flux:input wire:model="name" :label="__('Name')" required />

            <flux:input wire:model="link" :label="__('Link')" type="url" placeholder="https://example.com" />

            <div>
                @if ($currentLogoUrl)
                    <img
                        src="{{ $currentLogoUrl }}"
                        alt="{{ __('Current logo') }}"
                        class="mb-3 size-20 rounded-xl border border-zinc-200 object-cover shadow-sm dark:border-zinc-700"
                    />
                @endif

                <x-ui.file-upload
                    wire:model="logoFile"
                    :label="__('Logo')"
                    :hint="__('Max 5 MB. JPG, PNG, WebP, or SVG.')"
                    error-name="logoFile"
                    loading-target="logoFile"
                    :preview-url="$logoFile?->temporaryUrl()"
                    :preview-alt="__('Logo preview')"
                    accept=".jpg,.jpeg,.png,.webp,.svg,image/*"
                />
            </div>
        </div>

        <div class="ui-modal-footer">
            <flux:button type="button" variant="ghost" wire:click="closeFormModal">
                {{ __('Cancel') }}
            </flux:button>
            <flux:button type="submit" variant="primary" class="transition-transform duration-200 hover:scale-[1.02]">
                {{ $editingPlatformId ? __('Save changes') : __('Create platform') }}
            </flux:button>
        </div>
    </form>
</flux:modal>
