<div x-data="{ showHelp: false }" class="flex items-center gap-3">
    <x-nozenv::button x-on:click="showHelp = true">Open with x-model</x-nozenv::button>
    <x-nozenv::button variant="ghost" x-on:click="$dispatch('nozenvui-modal-open', { name: 'shortcuts' })">Open by name</x-nozenv::button>

    <x-nozenv::modal x-model="showHelp">
        <x-nozenv::modal.panel title="Help" size="sm">
            <x-nozenv::modal.body class="font-nz text-sm text-nz-muted">
                This modal is bound to <code>showHelp</code>.
            </x-nozenv::modal.body>
        </x-nozenv::modal.panel>
    </x-nozenv::modal>

    <x-nozenv::modal name="shortcuts">
        <x-nozenv::modal.panel title="Keyboard shortcuts" size="sm">
            <x-nozenv::modal.body class="font-nz text-sm text-nz-muted">
                Opened with the <code>nozenvui-modal-open</code> event.
            </x-nozenv::modal.body>
        </x-nozenv::modal.panel>
    </x-nozenv::modal>
</div>
