@props([
    'users',
    'platforms',
    'editingSubscriptionId' => null,
    'isRenewalForm' => false,
    'currentAttachmentUrl' => null,
    'attachmentFile' => null,
])

<flux:modal wire:model="showFormModal" class="max-w-xl">
    <form wire:submit="save" class="space-y-6">
        <div class="space-y-1 border-b border-zinc-100 pb-5 dark:border-zinc-800">
            <flux:heading size="lg" class="text-zinc-900 dark:text-white">
                @if ($isRenewalForm)
                    {{ __('Next subscription') }}
                @elseif ($editingSubscriptionId)
                    {{ __('Edit subscription') }}
                @else
                    {{ __('Add subscription') }}
                @endif
            </flux:heading>
            <flux:text class="text-zinc-500 dark:text-zinc-400">
                @if ($isRenewalForm)
                    {{ __('Review the suggested renewal details below. You can change any field before submitting.') }}
                @else
                    {{ __('Record payment details and attach an invoice if available.') }}
                @endif
            </flux:text>
        </div>

        <div class="ui-modal-section">
            <flux:select wire:model="subscriptionUserId" :label="__('User')" required>
                @foreach ($users as $user)
                    <flux:select.option :value="$user->id">{{ $user->name }} ({{ $user->username }})
                    </flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model="platform_id" :label="__('Platform')" required>
                <flux:select.option value="">{{ __('Select a platform') }}</flux:select.option>
                @foreach ($platforms as $platform)
                    <flux:select.option :value="$platform->id">
                        {{ $platform->name }}@if ($platform->trashed())
                            ({{ __('deleted') }})
                        @endif
                    </flux:select.option>
                @endforeach
            </flux:select>

            <div class="grid gap-5 sm:grid-cols-2">
                <flux:input wire:model="subscribed_at" :label="__('Subscribed at')" type="datetime-local" required />
                <flux:input wire:model="paid_at" :label="__('Paid at')" type="datetime-local" />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <flux:input wire:model="paid_amount"
                    :label="__('Paid amount (:symbol)', ['symbol' => config('currency.symbol')])" type="number"
                    step="0.01" min="0" required />
                <flux:select wire:model="subscribe_concurrency" :label="__('Billing cycle')" required>
                    <flux:select.option value="monthly">{{ __('Monthly') }}</flux:select.option>
                    <flux:select.option value="yearly">{{ __('Yearly') }}</flux:select.option>
                    @unless ($isRenewalForm)
                        <flux:select.option value="onetime">{{ __('One-time') }}</flux:select.option>
                    @endunless
                </flux:select>
            </div>

            @unless ($isRenewalForm)
                <x-ui.file-upload wire:model="attachmentFile" :label="__('Attachment')" :hint="__('PDF or image up to 10 MB.')"
                    error-name="attachmentFile" loading-target="attachmentFile" :current-url="$currentAttachmentUrl" :current-alt="__('View current invoice')"
                    accept=".pdf,.jpg,.jpeg,.png,.webp" />
            @endunless
        </div>

        <div class="ui-modal-footer">
            <flux:button type="button" variant="ghost" wire:click="closeFormModal">
                {{ __('Cancel') }}
            </flux:button>
            <flux:button type="submit" variant="primary" class="transition-transform duration-200 hover:scale-[1.02]">
                @if ($isRenewalForm)
                    {{ __('Record next subscription') }}
                @elseif ($editingSubscriptionId)
                    {{ __('Save changes') }}
                @else
                    {{ __('Create subscription') }}
                @endif
            </flux:button>
        </div>
    </form>
</flux:modal>
