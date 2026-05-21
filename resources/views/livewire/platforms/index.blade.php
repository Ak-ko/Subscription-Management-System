<div class="flex h-full w-full flex-1 flex-col gap-6">
    <x-platforms.header :show-trashed="$showTrashed" />

    <x-platforms.search />

    <x-platforms.table :platforms="$platforms" :show-trashed="$showTrashed" />

    <x-platforms.form-modal
        :editing-platform-id="$editingPlatformId"
        :current-logo-url="$currentLogoUrl"
        :logo-file="$logoFile"
    />

    <x-platforms.delete-modal :deleting-platform-name="$deletingPlatformName" />
</div>
