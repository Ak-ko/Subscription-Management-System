<?php

namespace App\Livewire\Platforms;

use App\Concerns\CompressesAndConvertsImages;
use App\Models\Platform;
use Flux\Flux;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Title('Platforms')]
class Index extends Component
{
    use CompressesAndConvertsImages, WithFileUploads, WithPagination;

    public string $search = '';

    public bool $showTrashed = false;

    public bool $showFormModal = false;

    #[Locked]
    public ?int $editingPlatformId = null;

    public string $name = '';

    public ?string $link = null;

    public ?TemporaryUploadedFile $logoFile = null;

    public ?string $currentLogoUrl = null;

    public bool $showDeleteModal = false;

    #[Locked]
    public ?int $deletingPlatformId = null;

    #[Locked]
    public string $deletingPlatformName = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedShowTrashed(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->editingPlatformId = null;
        $this->showFormModal = true;
    }

    public function openEditModal(int $platformId): void
    {
        $platform = $this->findPlatform($platformId);

        $this->editingPlatformId = $platform->id;
        $this->name = $platform->name;
        $this->link = $platform->link;
        $this->logoFile = null;
        $this->currentLogoUrl = $platform->logo_url;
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

        $data = [
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug($validated['name'], $this->editingPlatformId),
            'link' => $validated['link'],
        ];

        if ($this->logoFile) {
            $data['logo'] = $this->storeLogo($this->logoFile);
        }

        if ($this->editingPlatformId) {
            $platform = $this->findPlatform($this->editingPlatformId);

            if (isset($data['logo']) && $platform->logo) {
                Storage::disk('public')->delete($platform->logo);
            }

            $platform->update($data);

            Flux::toast(variant: 'success', text: __('Platform updated.'));
        } else {
            Platform::create($data);

            Flux::toast(variant: 'success', text: __('Platform created.'));
        }

        $this->closeFormModal();
    }

    public function confirmDelete(int $platformId): void
    {
        $platform = $this->findPlatform($platformId);

        $this->deletingPlatformId = $platform->id;
        $this->deletingPlatformName = $platform->name;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        if ($this->deletingPlatformId === null) {
            return;
        }

        $this->findPlatform($this->deletingPlatformId)->delete();

        $this->showDeleteModal = false;
        $this->deletingPlatformId = null;
        $this->deletingPlatformName = '';

        Flux::toast(variant: 'success', text: __('Platform deleted.'));
    }

    public function restore(int $platformId): void
    {
        Platform::onlyTrashed()->findOrFail($platformId)->restore();

        Flux::toast(variant: 'success', text: __('Platform restored.'));
    }

    public function render()
    {
        $query = Platform::query()
            ->when($this->search, fn ($builder) => $builder->where(function ($builder) {
                $builder->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('slug', 'like', '%'.$this->search.'%');
            }))
            ->orderBy('name');

        if ($this->showTrashed) {
            $query->onlyTrashed();
        }

        return view('livewire.platforms.index', [
            'platforms' => $query->paginate(10),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function formRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'link' => ['nullable', 'string', 'url', 'max:255'],
            'logoFile' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
        ];
    }

    private function findPlatform(int $platformId): Platform
    {
        if ($this->showTrashed) {
            return Platform::onlyTrashed()->findOrFail($platformId);
        }

        return Platform::findOrFail($platformId);
    }

    private function storeLogo(TemporaryUploadedFile $file): string
    {
        return $this->storeCompressedWebpImage(
            $file,
            config('images.logo.directory'),
            maxWidth: (int) config('images.logo.max_width'),
            maxHeight: (int) config('images.logo.max_height'),
        );
    }

    private function resetForm(): void
    {
        $this->reset('name', 'link', 'logoFile', 'currentLogoUrl', 'editingPlatformId');
        $this->resetValidation();
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'platform';

        if (! $this->slugExists($base, $ignoreId)) {
            return $base;
        }

        do {
            $slug = $base.'-'.Str::lower(Str::random(6));
        } while ($this->slugExists($slug, $ignoreId));

        return $slug;
    }

    private function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        return Platform::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists();
    }
}
