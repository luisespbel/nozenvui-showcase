<x-nozenv::table>
    <x-slot:header>
        <x-nozenv::table.head>Page</x-nozenv::table.head>
        <x-nozenv::table.head align="right">Section</x-nozenv::table.head>
    </x-slot:header>

    <x-nozenv::table.row :href="route('docs.show', 'components/button')">
        <x-nozenv::table.cell>Button</x-nozenv::table.cell>
        <x-nozenv::table.cell align="right">Components</x-nozenv::table.cell>
    </x-nozenv::table.row>
    <x-nozenv::table.row :href="route('docs.show', 'guides/livewire')">
        <x-nozenv::table.cell>Livewire</x-nozenv::table.cell>
        <x-nozenv::table.cell align="right">Guides</x-nozenv::table.cell>
    </x-nozenv::table.row>
</x-nozenv::table>
