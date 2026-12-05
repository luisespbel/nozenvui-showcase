<p>
    A top bar (<code>nav</code>) and a side menu (<code>sidebar</code>) for the
    <a href="{{ route('docs.show', 'components/layouts') }}" wire:navigate>app layout</a>. For the current position inside a
    hierarchy, see <a href="{{ route('docs.show', 'components/breadcrumb') }}" wire:navigate>Breadcrumb</a>.
</p>

<h2 id="nav">Top bar</h2>

<x-docs.example name="navigation.nav" />

<p>
    <code>nav</code> is a flex row, so a <code>&lt;div class="flex-1"&gt;&lt;/div&gt;</code> pushes the next elements to the
    right. <code>nav.separator</code> draws a short vertical line.
</p>

<h2 id="sidebar">Sidebar</h2>

<x-docs.example name="navigation.sidebar" />

<h2 id="active">Active link</h2>

<p>
    <code>nav.link</code> and <code>sidebar.link</code> mark themselves active, with <code>aria-current="page"</code>, when their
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

<x-docs.props :components="['nav', 'nav.brand', 'nav.link', 'nav.separator', 'sidebar', 'sidebar.group', 'sidebar.link', 'sidebar.separator']" />
