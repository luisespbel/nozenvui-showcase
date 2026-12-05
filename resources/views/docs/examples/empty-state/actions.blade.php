<x-nozenv::card>
    <x-nozenv::empty-state icon="inbox" title="No expenses yet" description="Expenses you add or import will show up here.">
        <x-nozenv::button variant="accent">
            <x-nozenv::icon name="plus" :size="14" /> Add expense
        </x-nozenv::button>
        <x-nozenv::button variant="outline">Import CSV</x-nozenv::button>
    </x-nozenv::empty-state>
</x-nozenv::card>
