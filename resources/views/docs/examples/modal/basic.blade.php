<x-nozenv::modal>
    <x-nozenv::modal.trigger>
        <x-nozenv::button variant="destructive">Rotate API key</x-nozenv::button>
    </x-nozenv::modal.trigger>

    <x-nozenv::modal.panel title="Rotate API key">
        <x-nozenv::modal.body class="font-nz text-sm text-nz-muted">
            Existing clients will stop working until they use the new key.
        </x-nozenv::modal.body>
        <x-nozenv::modal.footer>
            <x-nozenv::modal.close>
                <x-nozenv::button variant="ghost">Cancel</x-nozenv::button>
            </x-nozenv::modal.close>
            <x-nozenv::modal.close>
                <x-nozenv::button variant="destructive" x-on:click="$dispatch('toast', { type: 'success', message: 'Key rotated' })">
                    Rotate
                </x-nozenv::button>
            </x-nozenv::modal.close>
        </x-nozenv::modal.footer>
    </x-nozenv::modal.panel>
</x-nozenv::modal>
