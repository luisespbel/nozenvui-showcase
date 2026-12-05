<p>
    Two complete HTML documents to build pages on. Both set the <code>lang</code> attribute from the app locale, include the
    <a href="{{ route('docs.show', 'components/theme') }}" wire:navigate>theme script</a> and the
    <a href="{{ route('docs.show', 'components/theme') }}#color" wire:navigate><code>theme-color</code> metas</a>, and build the
    <code>&lt;title&gt;</code> as <code>"{title} — {app name}"</code>.
</p>

<h2 id="app">App layout</h2>

<p>
    A sidebar, a top bar and a scrollable main area. On large screens the sidebar is open; on small screens it slides over the
    content with a backdrop. The layout exposes an Alpine <code>sidebarOpen</code> flag to every element inside it, so a
    <a href="{{ route('docs.show', 'components/navigation') }}#trigger" wire:navigate><code>sidebar.trigger</code></a> in the top bar
    can toggle the sidebar. This wiki is built on it.
</p>

<x-docs.code>
    @verbatim
        <x-nozenv::layout.app title="Dashboard">
            <x-slot:head>
                @vite(['resources/css/app.css', 'resources/js/app.js'])
                @livewireStyles
            </x-slot:head>

            <x-slot:sidebar>
                <x-nozenv::sidebar>
                    <x-nozenv::sidebar.group label="General">
                        <x-nozenv::sidebar.link href="/" icon="home" navigate>Dashboard</x-nozenv::sidebar.link>
                    </x-nozenv::sidebar.group>
                </x-nozenv::sidebar>
            </x-slot:sidebar>

            <x-slot:nav>
                <x-nozenv::nav>
                    <x-nozenv::sidebar.trigger />
                    <div class="flex-1"></div>
                    <x-nozenv::theme.toggle />
                </x-nozenv::nav>
            </x-slot:nav>

            <div class="p-6">{{ $slot }}</div>

            <x-slot:scripts>
                <x-nozenv::toaster />
                @livewireScripts
            </x-slot:scripts>
        </x-nozenv::layout.app>
    @endverbatim
</x-docs.code>

<table>
    <thead>
        <tr><th>Slot</th><th>Content</th></tr>
    </thead>
    <tbody>
        <tr><td><code>head</code></td><td>End of <code>&lt;head&gt;</code>: <code>@@vite</code>, <code>@@livewireStyles</code>, meta tags.</td></tr>
        <tr><td><code>sidebar</code></td><td>Usually a <a href="{{ route('docs.show', 'components/navigation') }}#sidebar" wire:navigate>sidebar</a>. Omit it for pages without one.</td></tr>
        <tr><td><code>nav</code></td><td>Top bar, usually a <code>nav</code>.</td></tr>
        <tr><td>default</td><td>Page content, inside a scrollable <code>&lt;main&gt;</code>. It has no padding, so add your own.</td></tr>
        <tr><td><code>bottom</code></td><td>Below <code>&lt;main&gt;</code>, padded for the safe area: usually a <a href="{{ route('docs.show', 'components/navigation') }}#bottom-nav" wire:navigate>bottom-nav</a>.</td></tr>
        <tr><td><code>scripts</code></td><td>End of <code>&lt;body&gt;</code>: the toaster and <code>@@livewireScripts</code>.</td></tr>
    </tbody>
</table>

<h2 id="mobile">On phones</h2>

<ul>
    <li>
        The layout is as tall as <code>100dvh</code>, so the toolbars of mobile browsers do not cover the bottom of the page.
    </li>
    <li>
        Below <code>lg</code>, the open drawer closes with <kbd>Escape</kbd> and locks the scroll of the page and of
        <code>&lt;main&gt;</code>. On a desktop it does neither.
    </li>
    <li>
        The <code>bottom</code> slot sits under <code>&lt;main&gt;</code>. When you use it, the viewport meta adds
        <code>viewport-fit=cover</code> and the slot is padded with <code>env(safe-area-inset-bottom)</code>, so the bar clears the
        home indicator of notched phones.
    </li>
</ul>

<x-docs.code>
    @verbatim
        <x-nozenv::layout.app title="Budgets">
            ...

            <x-slot:bottom>
                <x-nozenv::bottom-nav>
                    <x-nozenv::bottom-nav.item href="/" icon="house">Home</x-nozenv::bottom-nav.item>
                    <x-nozenv::bottom-nav.item href="/budgets" icon="piggy-bank">Budgets</x-nozenv::bottom-nav.item>
                </x-nozenv::bottom-nav>
            </x-slot:bottom>
        </x-nozenv::layout.app>
    @endverbatim
</x-docs.code>

<x-nozenv::alert class="docs-note">
    The <code>bottom-nav</code> stays at the bottom because it takes its own place in the layout, not because it is
    <code>fixed</code>. Outside <code>layout.app</code>, position it and add the safe-area padding yourself.
</x-nozenv::alert>

<h2 id="auth">Auth layout</h2>

<p>A centered, narrow column for login, registration and password pages.</p>

<x-docs.code>
    @verbatim
        <x-nozenv::layout.auth title="Log in">
            <x-slot:head>
                @vite(['resources/css/app.css', 'resources/js/app.js'])
            </x-slot:head>

            <x-slot:logo>
                <x-nozenv::icon name="terminal" :size="28" class="text-nz-accent" />
            </x-slot:logo>

            <x-nozenv::card>
                <x-nozenv::card.body>
                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf
                        ...
                    </form>
                </x-nozenv::card.body>
            </x-nozenv::card>

            <x-slot:footer>
                No account? <a href="{{ route('register') }}" class="text-nz-accent">Sign up</a>
            </x-slot:footer>
        </x-nozenv::layout.auth>
    @endverbatim
</x-docs.code>

<p>Its slots are <code>head</code>, <code>logo</code>, the default slot, <code>footer</code> and <code>scripts</code>.</p>

<h2 id="livewire">Using them as Livewire layouts</h2>

<p>
    Both are anonymous components, so a full-page Livewire component can use them like any other layout. Remember to add
    Livewire's assets through the <code>head</code> and <code>scripts</code> slots, as explained in the
    <a href="{{ route('docs.show', 'guides/livewire') }}#assets" wire:navigate>Livewire guide</a>.
</p>

<h2 id="props">Props</h2>

<x-docs.props :components="['layout.app', 'layout.auth']" />
