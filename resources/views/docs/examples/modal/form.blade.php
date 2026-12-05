<x-nozenv::modal>
    <x-nozenv::modal.trigger>
        <x-nozenv::button variant="accent">
            <x-nozenv::icon name="plus" :size="14" /> New project
        </x-nozenv::button>
    </x-nozenv::modal.trigger>

    <x-nozenv::modal.panel title="New project" size="lg">
        <form x-on:submit.prevent="open = false; $dispatch('toast', { type: 'success', message: 'Project created' })">
            <x-nozenv::modal.body class="space-y-4">
                <div>
                    <x-nozenv::label for="project-name" required>Name</x-nozenv::label>
                    <x-nozenv::input id="project-name" name="name" placeholder="my-app" autofocus required />
                </div>
                <div>
                    <x-nozenv::label for="project-region">Region</x-nozenv::label>
                    <x-nozenv::select id="project-region" name="region">
                        <option value="us">us-east</option>
                        <option value="eu">eu-west</option>
                    </x-nozenv::select>
                </div>
            </x-nozenv::modal.body>
            <x-nozenv::modal.footer>
                <x-nozenv::modal.close>
                    <x-nozenv::button variant="ghost">Cancel</x-nozenv::button>
                </x-nozenv::modal.close>
                <x-nozenv::button type="submit" variant="accent">Create</x-nozenv::button>
            </x-nozenv::modal.footer>
        </form>
    </x-nozenv::modal.panel>
</x-nozenv::modal>
