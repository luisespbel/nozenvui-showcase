<x-nozenv::modal>
    <x-nozenv::modal.trigger>
        <x-nozenv::button variant="accent">
            <x-nozenv::icon name="plus" :size="14" /> New category
        </x-nozenv::button>
    </x-nozenv::modal.trigger>

    <x-nozenv::modal.panel title="New category" side="responsive">
        <form x-data="{ icon: 'tag' }" x-on:submit.prevent="open = false; $dispatch('toast', { type: 'success', message: `Saved with the ${icon} icon` })">
            <x-nozenv::modal.body class="space-y-4">
                <div>
                    <x-nozenv::label for="category-name" required>Name</x-nozenv::label>
                    <x-nozenv::input id="category-name" placeholder="Coffee" autofocus required />
                </div>
                <div>
                    <x-nozenv::label for="new-category-icon">Icon</x-nozenv::label>
                    {{-- Escape closes the open grid, not the modal. --}}
                    <x-nozenv::icon-picker
                        id="new-category-icon"
                        x-model="icon"
                        value="tag"
                        color="chart-2"
                        :options="['tag' => 'Tag', 'coffee' => 'Coffee', 'shirt' => 'Clothes', 'book-open' => 'Books', 'music' => 'Music', 'gift' => 'Gifts']"
                    />
                </div>
            </x-nozenv::modal.body>
            <x-nozenv::modal.footer>
                <x-nozenv::button type="submit" variant="accent">Create</x-nozenv::button>
            </x-nozenv::modal.footer>
        </form>
    </x-nozenv::modal.panel>
</x-nozenv::modal>
