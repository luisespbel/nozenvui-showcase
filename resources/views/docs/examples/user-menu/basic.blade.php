<x-nozenv::nav class="rounded-nz border justify-between">
    <x-nozenv::nav.brand href="#" icon="terminal">acme</x-nozenv::nav.brand>

    <x-nozenv::user-menu name="Ada Lovelace" email="ada@example.com">
        <x-nozenv::dropdown.item href="#" icon="user">Profile</x-nozenv::dropdown.item>
        <x-nozenv::dropdown.item href="#" icon="settings">Settings</x-nozenv::dropdown.item>
        <x-nozenv::dropdown.separator />
        <x-nozenv::dropdown.item icon="log-out" destructive>Log out</x-nozenv::dropdown.item>
    </x-nozenv::user-menu>
</x-nozenv::nav>
