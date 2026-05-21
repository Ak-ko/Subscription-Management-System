@php
    $secureAppUrl = str_starts_with(config('app.url'), 'http://')
        ? 'https://'.parse_url(config('app.url'), PHP_URL_HOST)
        : config('app.url');
@endphp

<div
    x-data="{
        checking: true,
        supported: false,
        showForm: false,
        loading: false,
        error: null,
        secureAppUrl: @js($secureAppUrl),
        syncSupport() {
            if (! window.Passkeys) {
                this.checking = true;
                this.supported = false;

                return;
            }

            this.checking = false;
            this.supported = window.Passkeys.isSupported();
        },
        init() {
            this.syncSupport();

            window.addEventListener('passkeys:ready', () => this.syncSupport());
            document.addEventListener('livewire:navigated', () => this.syncSupport());

            let attempts = 0;
            const timer = setInterval(() => {
                this.syncSupport();

                if (window.Passkeys || ++attempts >= 50) {
                    clearInterval(timer);

                    if (! window.Passkeys) {
                        this.checking = false;
                    }
                }
            }, 100);
        },
        needsSecureContext() {
            return ! window.isSecureContext;
        },
        async register() {
            const name = $wire.passkeyName?.trim();

            if (! name) {
                return;
            }

            this.loading = true;
            this.error = null;

            try {
                await window.Passkeys.register({ name });
                $wire.set('passkeyName', '');
                this.showForm = false;
                await $wire.loadPasskeys();
            } catch (e) {
                if (e.constructor?.name !== 'UserCancelledError') {
                    this.error = e.message;
                }
            } finally {
                this.loading = false;
            }
        },
        cancel() {
            this.showForm = false;
            $wire.set('passkeyName', '');
            this.error = null;
        },
    }"
>
    <div x-show="checking" x-cloak>
        <flux:text>{{ __('Checking passkey support...') }}</flux:text>
    </div>

    <div x-show="! checking && ! supported && needsSecureContext()" x-cloak class="space-y-2">
        <flux:text>
            {{ __('Passkeys require a secure connection (HTTPS). Open this site over HTTPS and try again.') }}
        </flux:text>
        <flux:link href="{{ $secureAppUrl }}" external>
            {{ $secureAppUrl }}
        </flux:link>
    </div>

    <div x-show="! checking && ! supported && ! needsSecureContext()" x-cloak>
        <flux:text>{{ __('Passkeys are not supported in this browser.') }}</flux:text>
    </div>

    <div x-show="! checking && supported && ! showForm" x-cloak>
        <flux:button
            variant="primary"
            icon="plus"
            x-on:click="showForm = true"
        >
            {{ __('Add passkey') }}
        </flux:button>
    </div>

    <div
        x-show="! checking && supported && showForm"
        x-cloak
        class="space-y-4 rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-700 dark:bg-zinc-800/50"
    >
        <flux:input
            wire:model.live="passkeyName"
            :label="__('Passkey name')"
            :placeholder="__('e.g., MacBook Pro, iPhone')"
            x-on:keydown.enter.prevent="register()"
            autofocus
        />
        <flux:text class="!mt-1">{{ __('Give this passkey a name to help you identify it later.') }}</flux:text>

        <p x-show="error" x-text="error" x-cloak class="text-sm text-red-600 dark:text-red-400"></p>

        <div class="flex gap-2">
            <flux:button
                variant="primary"
                x-on:click="register()"
                x-bind:disabled="loading || ! $wire.passkeyName?.trim()"
            >
                <span x-show="! loading">{{ __('Register passkey') }}</span>
                <span x-show="loading" x-cloak>{{ __('Registering...') }}</span>
            </flux:button>
            <flux:button
                variant="ghost"
                x-on:click="cancel()"
            >
                {{ __('Cancel') }}
            </flux:button>
        </div>
    </div>
</div>
