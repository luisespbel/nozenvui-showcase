<p>
    Una barra superior (<code>nav</code>), un menú lateral (<code>sidebar</code>) con su botón para abrirlo y una barra inferior
    para móviles (<code>bottom-nav</code>), todo para el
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

<p>La barra lateral hace scroll de su propio contenido cuando los enlaces no caben, así que los menús largos no necesitan clases extra.</p>

<h2 id="trigger">Botón de la barra lateral</h2>

<p>
    <code>sidebar.trigger</code> es el botón de hamburguesa que abre y cierra la barra lateral de <code>layout.app</code>. Alterna
    <code>sidebarOpen</code>, mantiene <code>aria-expanded</code> al día y tiene un <code>aria-label</code> traducido. El slot
    reemplaza el icono <code>menu</code>, y un <code>x-on:click</code> se ejecuta después del cambio.
</p>

<x-docs.example name="navigation.trigger" />

<p>
    Se ve en todas las pantallas: en escritorio colapsa la barra lateral. Añade <code>class="lg:hidden"</code> para mostrarlo solo en
    móviles, donde la barra lateral es un cajón:
</p>

<x-docs.code>
    @verbatim
        <x-slot:nav>
            <x-nozenv::nav>
                <x-nozenv::sidebar.trigger class="lg:hidden" />
                <x-nozenv::nav.brand href="/" icon="wallet">Budget</x-nozenv::nav.brand>
            </x-nozenv::nav>
        </x-slot:nav>
    @endverbatim
</x-docs.code>

<h2 id="bottom-nav">Navegación inferior</h2>

<p>
    Una barra de cuatro o cinco destinos para móviles. Se oculta desde <code>lg</code>, donde manda la barra lateral, y va en el
    <a href="{{ route('docs.show', 'components/layouts') }}#mobile" wire:navigate>slot <code>bottom</code></a> de
    <code>layout.app</code>.
</p>

<x-docs.example name="navigation.bottom-nav" />

<x-docs.code>
    @verbatim
        <x-slot:bottom>
            <x-nozenv::bottom-nav>
                <x-nozenv::bottom-nav.item :href="route('home')" icon="house" navigate>Home</x-nozenv::bottom-nav.item>
                <x-nozenv::bottom-nav.item :href="route('transactions.index')" icon="arrow-left-right" navigate
                    :active="request()->routeIs('transactions.*')">
                    Transactions
                </x-nozenv::bottom-nav.item>
            </x-nozenv::bottom-nav>
        </x-slot:bottom>
    @endverbatim
</x-docs.code>

<ul>
    <li>
        Es solo para enlaces: cada elemento renderiza un <code>&lt;a&gt;</code>. Las acciones, como "Nuevo gasto", van en un
        <a href="{{ route('docs.show', 'components/fab') }}" wire:navigate>botón flotante</a>.
    </li>
    <li>
        Cada elemento crece según su etiqueta y nunca mide menos de 44&nbsp;px, así que etiquetas largas como "Presupuestos" caben
        en una pantalla de 320&nbsp;px.
    </li>
    <li>
        El estado activo automático compara la URL exacta. Para mantener un elemento activo en sus páginas hijas, pasa
        <code>:active="request()-&gt;routeIs('transactions.*')"</code>.
    </li>
</ul>

<h2 id="active">Enlace activo</h2>

<p>
    <code>nav.link</code>, <code>sidebar.link</code> y <code>bottom-nav.item</code> se marcan como activos, con <code>aria-current="page"</code>, cuando su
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

<x-docs.props :components="['nav', 'nav.brand', 'nav.link', 'nav.separator', 'sidebar', 'sidebar.group', 'sidebar.link', 'sidebar.separator', 'sidebar.trigger', 'bottom-nav', 'bottom-nav.item']" />
