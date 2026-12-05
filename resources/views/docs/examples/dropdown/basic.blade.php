<x-nozenv::dropdown>
    <x-nozenv::dropdown.trigger>
        <x-nozenv::button variant="outline">
            Actions <x-nozenv::icon name="chevron-down" :size="14" />
        </x-nozenv::button>
    </x-nozenv::dropdown.trigger>

    <x-nozenv::dropdown.menu>
        <x-nozenv::dropdown.item href="#" icon="pencil">Edit</x-nozenv::dropdown.item>
        <x-nozenv::dropdown.item icon="copy" x-on:click="$dispatch('toast', { message: 'Duplicated' })">Duplicate</x-nozenv::dropdown.item>
        <x-nozenv::dropdown.separator />
        <x-nozenv::dropdown.item icon="trash-2" destructive>Delete</x-nozenv::dropdown.item>
    </x-nozenv::dropdown.menu>
</x-nozenv::dropdown>
