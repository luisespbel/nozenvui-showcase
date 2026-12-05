<p>
    A <a href="{{ route('docs.show', 'components/dropdown') }}" wire:navigate>dropdown</a> with the user's avatar and name as its
    trigger, and their name and email at the top of the menu. The items are yours: put them in the slot.
</p>

<h2 id="usage">Usage</h2>

<x-docs.example name="user-menu.basic" />

<p>The name is hidden on small screens, where only the avatar is shown.</p>

<h2 id="logout">Logging out</h2>

<p>Logging out needs a POST request. Wrap the item in a form and make it a submit button:</p>

<x-docs.code>
    @verbatim
        <x-nozenv::user-menu :name="auth()->user()->name" :email="auth()->user()->email">
            <x-nozenv::dropdown.item :href="route('profile')" icon="user" navigate>Profile</x-nozenv::dropdown.item>
            <x-nozenv::dropdown.separator />
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-nozenv::dropdown.item type="submit" icon="log-out" destructive>Log out</x-nozenv::dropdown.item>
            </form>
        </x-nozenv::user-menu>
    @endverbatim
</x-docs.code>

<p>In a sidebar footer, open the menu upwards with <code>side="top"</code> and <code>align="left"</code>.</p>

<h2 id="props">Props</h2>

<x-docs.props components="user-menu" />
