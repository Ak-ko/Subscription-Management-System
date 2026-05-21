<?php

namespace App\Livewire\Subscriptions;

use App\Concerns\CompressesAndConvertsImages;
use App\Concerns\CompressesPdfAttachments;
use App\Enums\SubscribeConcurrency;
use App\Models\Platform;
use App\Models\Subscription;
use App\Models\User;
use App\Services\SubscriptionDashboard;
use App\Services\SubscriptionExporter;
use App\Support\Money;
use App\Support\SubscriptionRenewal;
use Flux\Flux;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Title('Subscriptions')]
class Index extends Component
{
    use CompressesAndConvertsImages, CompressesPdfAttachments, WithFileUploads, WithPagination;

    public string $search = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public ?int $userId = null;

    public ?int $platformId = null;

    public bool $showFormModal = false;

    public bool $isRenewalForm = false;

    #[Locked]
    public ?int $editingSubscriptionId = null;

    #[Locked]
    public ?int $renewalSourceSubscriptionId = null;

    public ?int $platform_id = null;

    public ?int $subscriptionUserId = null;

    public string $subscribed_at = '';

    public string $paid_amount = '';

    public ?string $paid_at = null;

    public string $subscribe_concurrency = 'monthly';

    public ?TemporaryUploadedFile $attachmentFile = null;

    public ?string $currentAttachmentUrl = null;

    public bool $showDeleteModal = false;

    #[Locked]
    public ?int $deletingSubscriptionId = null;

    #[Locked]
    public string $deletingSubscriptionLabel = '';

    public function mount(): void
    {
        $this->dateFrom = now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = now()->endOfMonth()->format('Y-m-d');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatedDateTo(): void
    {
        $this->resetPage();
    }

    public function updatedUserId(mixed $value): void
    {
        $this->userId = blank($value) ? null : (int) $value;
        $this->resetPage();
    }

    public function updatedPlatformId(mixed $value): void
    {
        $this->platformId = blank($value) ? null : (int) $value;
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->isRenewalForm = false;
        $this->renewalSourceSubscriptionId = null;
        $this->editingSubscriptionId = null;
        $this->showFormModal = true;
    }

    public function openNextSubscriptionModal(int $subscriptionId): void
    {
        $subscription = $this->findSubscription($subscriptionId);

        if (! $subscription->canRenew()) {
            return;
        }

        $this->resetForm();
        $this->isRenewalForm = true;
        $this->renewalSourceSubscriptionId = $subscription->id;
        $this->editingSubscriptionId = null;

        $suggested = SubscriptionRenewal::suggestedFrom($subscription);

        $this->subscriptionUserId = $suggested['subscriptionUserId'];
        $this->platform_id = $suggested['platform_id'];
        $this->subscribed_at = $suggested['subscribed_at'];
        $this->paid_at = $suggested['paid_at'];
        $this->paid_amount = $suggested['paid_amount'];
        $this->subscribe_concurrency = $suggested['subscribe_concurrency'];
        $this->showFormModal = true;
    }

    public function openEditModal(int $subscriptionId): void
    {
        $subscription = $this->findSubscription($subscriptionId);

        $this->isRenewalForm = false;
        $this->renewalSourceSubscriptionId = null;
        $this->editingSubscriptionId = $subscription->id;
        $this->subscriptionUserId = $subscription->user_id;
        $this->platform_id = $subscription->platform_id;
        $this->subscribed_at = $subscription->subscribed_at->format('Y-m-d\TH:i');
        $this->paid_amount = (string) $subscription->paid_amount;
        $this->paid_at = $subscription->paid_at?->format('Y-m-d\TH:i');
        $this->subscribe_concurrency = $subscription->subscribe_concurrency->value;
        $this->attachmentFile = null;
        $this->currentAttachmentUrl = $subscription->attachment_url;
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->resetForm();
    }

    public function save(): void
    {
        $validated = $this->validate($this->formRules());

        $cycle = SubscribeConcurrency::from($validated['subscribe_concurrency']);
        $subscribedAt = Carbon::parse($validated['subscribed_at']);

        $data = [
            'user_id' => $validated['subscriptionUserId'],
            'platform_id' => $validated['platform_id'],
            'paid_amount' => $validated['paid_amount'],
            'currency' => Money::code(),
            'subscribed_at' => $validated['subscribed_at'],
            'paid_at' => $validated['paid_at'] ?? null,
            'subscribe_concurrency' => $validated['subscribe_concurrency'],
            'next_subscribed_at' => SubscriptionRenewal::nextBillingDate($subscribedAt, $cycle),
        ];

        if ($this->attachmentFile) {
            $data['attachment'] = $this->storeAttachment($this->attachmentFile);
        }

        if ($this->editingSubscriptionId) {
            $subscription = $this->findSubscription($this->editingSubscriptionId);

            if (isset($data['attachment']) && $subscription->attachment) {
                Storage::disk('public')->delete($subscription->attachment);
            }

            $subscription->update($data);

            Flux::toast(variant: 'success', text: __('Subscription updated.'));
        } else {
            Subscription::create($data);

            Flux::toast(
                variant: 'success',
                text: $this->isRenewalForm
                    ? __('Next subscription recorded.')
                    : __('Subscription created.'),
            );
        }

        $this->closeFormModal();
    }

    public function confirmDelete(int $subscriptionId): void
    {
        $subscription = $this->findSubscription($subscriptionId);

        $this->deletingSubscriptionId = $subscription->id;
        $this->deletingSubscriptionLabel = $subscription->platform->name;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        if ($this->deletingSubscriptionId === null) {
            return;
        }

        $subscription = $this->findSubscription($this->deletingSubscriptionId);

        if ($subscription->attachment) {
            Storage::disk('public')->delete($subscription->attachment);
        }

        $subscription->delete();

        $this->showDeleteModal = false;
        $this->deletingSubscriptionId = null;
        $this->deletingSubscriptionLabel = '';

        Flux::toast(variant: 'success', text: __('Subscription deleted.'));
    }

    public function export(SubscriptionExporter $exporter): StreamedResponse
    {
        $subscriptions = $this->filteredSubscriptionsQuery()
            ->with(['platform', 'user'])
            ->orderByDesc('subscribed_at')
            ->get();

        return $exporter->download($subscriptions, 'subscriptions-'.now()->format('Y-m-d').'.xlsx');
    }

    public function render(SubscriptionDashboard $dashboard)
    {
        $filteredQuery = $this->filteredSubscriptionsQuery();
        $stats = $dashboard->build($filteredQuery, $this->dateFrom, $this->dateTo);

        return view('livewire.subscriptions.index', [
            'subscriptions' => (clone $filteredQuery)
                ->with(['platform', 'user'])
                ->orderByDesc('subscribed_at')
                ->paginate(10),
            'platforms' => $this->platformsForForm(),
            'users' => User::query()->orderBy('name')->get(['id', 'name', 'username']),
            'stats' => $stats,
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function formRules(): array
    {
        return [
            'subscriptionUserId' => ['required', Rule::exists('users', 'id')],
            'platform_id' => [
                'required',
                Rule::exists('platforms', 'id')
                    ->when(! $this->editingSubscriptionId, fn ($rule) => $rule->whereNull('deleted_at')),
            ],
            'subscribed_at' => ['required', 'date'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'paid_at' => ['nullable', 'date'],
            'subscribe_concurrency' => ['required', Rule::enum(SubscribeConcurrency::class)],
            'attachmentFile' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    private function filteredSubscriptionsQuery(): Builder
    {
        return Subscription::query()
            ->when($this->userId, fn (Builder $builder) => $builder->where('user_id', $this->userId))
            ->when($this->platformId, fn (Builder $builder) => $builder->where('platform_id', $this->platformId))
            ->whereBetween('subscribed_at', [
                $this->dateFrom.' 00:00:00',
                $this->dateTo.' 23:59:59',
            ])
            ->when($this->search, fn (Builder $builder) => $builder->where(function (Builder $builder) {
                $builder->whereHas('platform', fn (Builder $platform) => $platform->withTrashed()
                    ->where(function (Builder $platform) {
                        $platform->where('name', 'like', '%'.$this->search.'%')
                            ->orWhere('slug', 'like', '%'.$this->search.'%');
                    }))
                    ->orWhereHas('user', fn (Builder $user) => $user
                        ->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('username', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%'));
            }));
    }

    private function findSubscription(int $subscriptionId): Subscription
    {
        return Subscription::query()
            ->with(['platform', 'user'])
            ->findOrFail($subscriptionId);
    }

    /**
     * @return Collection<int, Platform>
     */
    private function platformsForForm(): Collection
    {
        $platforms = Platform::query()->orderBy('name')->get();

        if ($this->platform_id === null || $platforms->contains('id', $this->platform_id)) {
            return $platforms;
        }

        $deleted = Platform::onlyTrashed()->find($this->platform_id);

        if ($deleted === null) {
            return $platforms;
        }

        return $platforms->push($deleted)->sortBy('name')->values();
    }

    private function storeAttachment(TemporaryUploadedFile $file): string
    {
        $directory = config('pdf.directory', config('images.attachment.directory'));

        if ($this->isPdfAttachment($file)) {
            return $this->storeCompressedPdf($file, $directory);
        }

        if ($this->isRasterImage($file)) {
            return $this->storeCompressedWebpImage(
                $file,
                $directory,
                maxWidth: (int) config('images.attachment.max_width'),
                maxHeight: (int) config('images.attachment.max_height'),
            );
        }

        return $file->store($directory, 'public');
    }

    private function resetForm(): void
    {
        $this->reset(
            'platform_id',
            'subscriptionUserId',
            'subscribed_at',
            'paid_amount',
            'paid_at',
            'subscribe_concurrency',
            'attachmentFile',
            'currentAttachmentUrl',
            'editingSubscriptionId',
            'isRenewalForm',
            'renewalSourceSubscriptionId',
        );
        $this->subscriptionUserId = Auth::id();
        $this->subscribe_concurrency = SubscribeConcurrency::Monthly->value;
        $this->isRenewalForm = false;
        $this->resetValidation();
    }
}
