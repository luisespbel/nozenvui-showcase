<x-nozenv::modal>
    {{-- transform-gpu keeps the fixed fab inside this preview. The panel stays outside the frame. --}}
    <div class="relative mx-auto h-72 max-w-xs overflow-hidden rounded-nz border border-nz-border transform-gpu">
        <x-nozenv::empty-state icon="wallet" title="No accounts yet" description="Add one to start tracking." />

        <x-nozenv::modal.trigger>
            <x-nozenv::fab label="New account" icon="wallet" />
        </x-nozenv::modal.trigger>
    </div>

    <x-nozenv::modal.panel title="New account" side="responsive">
        <form x-on:submit.prevent="open = false; $dispatch('toast', { type: 'success', message: 'Account created' })">
            <x-nozenv::modal.body>
                <x-nozenv::label for="account-name" required>Name</x-nozenv::label>
                <x-nozenv::input id="account-name" placeholder="Savings" autofocus required />
            </x-nozenv::modal.body>
            <x-nozenv::modal.footer>
                <x-nozenv::button type="submit" variant="accent">Create</x-nozenv::button>
            </x-nozenv::modal.footer>
        </form>
    </x-nozenv::modal.panel>
</x-nozenv::modal>
