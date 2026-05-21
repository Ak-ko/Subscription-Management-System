<x-layouts::auth :title="__('Log in')">
    <div class="ui-panel w-full max-w-md p-6 shadow-lg shadow-zinc-300/30 dark:shadow-none sm:p-8">
        <div class="flex flex-col gap-6">
            <x-auth-header
                :title="__('Log in to your account')"
                :description="__('Enter your email or username and password below to log in')"
            />

            <x-auth-session-status class="text-center" :status="session('status')" />

            <x-passkey-verify />

            <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
                @csrf

                <flux:input
                    name="login"
                    :label="__('Email or username')"
                    :value="old('login')"
                    type="text"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="email@example.com or username"
                />

                <div class="relative">
                    <flux:input
                        name="password"
                        :label="__('Password')"
                        type="password"
                        required
                        autocomplete="current-password"
                        :placeholder="__('Password')"
                        viewable
                    />

                    @if (Route::has('password.request'))
                        <flux:link class="absolute top-0 text-sm end-0" :href="route('password.request')" wire:navigate>
                            {{ __('Forgot your password?') }}
                        </flux:link>
                    @endif
                </div>

                <flux:checkbox name="remember" :label="__('Remember me')" :checked="old('remember')" />

                <flux:button variant="primary" type="submit" class="w-full transition-transform duration-200 hover:scale-[1.01]" data-test="login-button">
                    {{ __('Log in') }}
                </flux:button>
            </form>
        </div>
    </div>
</x-layouts::auth>
