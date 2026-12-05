<div x-data="{ photo: null }" class="max-w-sm space-y-2">
    <x-nozenv::file-upload x-model="photo" accept="image/*" icon="image" label="Drop a photo" />

    <p class="font-nz text-xs text-nz-muted" x-text="photo ? `x-model holds a File: ${photo.name}, ${photo.type}` : 'x-model holds null'"></p>
</div>
