<p>
    Un <a href="{{ route('docs.show', 'components/dropdown') }}" wire:navigate>dropdown</a> cuyo disparador es el avatar y el nombre
    del usuario, con su nombre y email al principio del menú. Las opciones las pones tú, en el slot.
</p>

<h2 id="usage">Uso</h2>

<x-docs.example name="user-menu.basic" />

<p>En pantallas pequeñas el nombre se oculta y solo se ve el avatar.</p>

<h2 id="logout">Cerrar sesión</h2>

<p>Cerrar sesión necesita una petición POST. Envuelve la opción en un formulario y conviértela en botón de envío:</p>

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

<p>En el pie de una barra lateral, ábrelo hacia arriba con <code>side="top"</code> y <code>align="left"</code>.</p>

<h2 id="props">Props</h2>

<x-docs.props components="user-menu" />
