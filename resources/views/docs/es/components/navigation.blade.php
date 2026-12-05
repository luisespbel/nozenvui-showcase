<p>
    Una barra superior (<code>nav</code>) y un menú lateral (<code>sidebar</code>) para el
    <a href="{{ route('docs.show', 'components/layouts') }}" wire:navigate>layout de aplicación</a>. Para indicar la posición dentro
    de una jerarquía, consulta <a href="{{ route('docs.show', 'components/breadcrumb') }}" wire:navigate>Breadcrumb</a>.
</p>

<h2 id="nav">Barra superior</h2>

<x-docs.example name="navigation.nav" />

<p>
    <code>nav</code> es una fila flex, así que un <code>&lt;div class="flex-1"&gt;&lt;/div&gt;</code> empuja los siguientes elementos
    a la derecha. <code>nav.separator</code> dibuja una línea vertical corta.
</p>

<h2 id="sidebar">Barra lateral</h2>

<x-docs.example name="navigation.sidebar" />

<h2 id="active">Enlace activo</h2>

<p>
    <code>nav.link</code> y <code>sidebar.link</code> se marcan como activos, con <code>aria-current="page"</code>, cuando su
    <code>href</code> coincide con la URL actual. Pasa <code>:active</code> para decidirlo tú, por ejemplo para mantener resaltada una
    sección en sus páginas hijas:
</p>

<x-docs.code>
    @verbatim
        <x-nozenv::sidebar.link :href="route('users.index')" :active="request()->routeIs('users.*')" icon="users">
            Users
        </x-nozenv::sidebar.link>
    @endverbatim
</x-docs.code>

<p>Añade <code>navigate</code> a cualquier enlace para usar <code>wire:navigate</code>.</p>

<h2 id="props">Props</h2>

<x-docs.props :components="['nav', 'nav.brand', 'nav.link', 'nav.separator', 'sidebar', 'sidebar.group', 'sidebar.link', 'sidebar.separator']" />
