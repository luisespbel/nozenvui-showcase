<p>
    A top bar (<code>nav</code>), a side menu (<code>sidebar</code>) with its toggle button and a bottom bar for phones
    (<code>bottom-nav</code>), all for the <a href="{{ route('docs.show', 'components/layouts') }}" wire:navigate>app layout</a>.
    For the current position inside a hierarchy, see
    <a href="{{ route('docs.show', 'components/breadcrumb') }}" wire:navigate>Breadcrumb</a>.
</p>

<h2 id="nav">Top bar</h2>

<x-docs.example name="navigation.nav" />

<p>
    <code>nav</code> is a flex row, so a <code>&lt;div class="flex-1"&gt;&lt;/div&gt;</code> pushes the next elements to the
    right. <code>nav.separator</code> draws a short vertical line.
</p>

<h2 id="sidebar">Sidebar</h2>

<x-docs.example name="navigation.sidebar" />

<p>The sidebar scrolls its own content when the links do not fit, so long menus need no extra classes.</p>

<h2 id="trigger">Sidebar toggle</h2>

<p>
    <code>sidebar.trigger</code> is the hamburger button that opens and closes the sidebar of <code>layout.app</code>. It toggles
    <code>sidebarOpen</code>, keeps <code>aria-expanded</code> in sync and has a translated <code>aria-label</code>. The slot
    replaces the <code>menu</code> icon, and an <code>x-on:click</code> runs after the toggle.
</p>

<x-docs.example name="navigation.trigger" />

<p>
    It is visible on every screen: on a desktop it collapses the sidebar. Add <code>class="lg:hidden"</code> to show it only on
    phones, where the sidebar is a drawer:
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

<h2 id="bottom-nav">Bottom navigation</h2>

<p>
    A bar of four or five destinations for phones. It hides itself from <code>lg</code> up, where the sidebar takes over, and
    goes in the <a href="{{ route('docs.show', 'components/layouts') }}#mobile" wire:navigate><code>bottom</code> slot</a> of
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
        It is for links only: every item renders an <code>&lt;a&gt;</code>. Put actions, such as "New expense", in a
        <a href="{{ route('docs.show', 'components/fab') }}" wire:navigate>floating button</a>.
    </li>
    <li>
        Each item grows with its label and is never narrower than 44&nbsp;px, so long labels such as "Presupuestos" still fit on
        a 320&nbsp;px screen.
    </li>
    <li>
        The automatic active state compares the exact URL. To keep an item active on its child pages, pass
        <code>:active="request()-&gt;routeIs('transactions.*')"</code>.
    </li>
</ul>

<h2 id="active">Active link</h2>

<p>
    <code>nav.link</code>, <code>sidebar.link</code> and <code>bottom-nav.item</code> mark themselves active, with <code>aria-current="page"</code>, when their
    <code>href</code> matches the current URL. Pass <code>:active</code> to decide yourself, for example to keep a section
    highlighted on its child pages:
</p>

<x-docs.code>
    @verbatim
        <x-nozenv::sidebar.link :href="route('users.index')" :active="request()->routeIs('users.*')" icon="users">
            Users
        </x-nozenv::sidebar.link>
    @endverbatim
</x-docs.code>

<p>Add <code>navigate</code> to any link to use <code>wire:navigate</code>.</p>

<h2 id="props">Props</h2>

<x-docs.props :components="['nav', 'nav.brand', 'nav.link', 'nav.separator', 'sidebar', 'sidebar.group', 'sidebar.link', 'sidebar.separator', 'sidebar.trigger', 'bottom-nav', 'bottom-nav.item']" />
