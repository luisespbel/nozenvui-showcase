<p>
    Two complete HTML documents to build pages on. Both set the <code>lang</code> attribute from the app locale, include the
    <a href="{{ route('docs.show', 'components/theme') }}" wire:navigate>theme script</a> and build the
    <code>&lt;title&gt;</code> as <code>"{title} — {app name}"</code>.
</p>

<h2 id="app">App layout</h2>

<p>
    A sidebar, a top bar and a scrollable main area. On large screens the sidebar is open; on small screens it slides over the
    content with a backdrop. The layout exposes an Alpine <code>sidebarOpen</code> flag to every element inside it, so a button
    in the top bar can toggle the sidebar. This wiki is built on it.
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
                    <x-nozenv::button variant="ghost" size="sm" x-on:click="sidebarOpen = !sidebarOpen" aria-label="Toggle sidebar">
                        <x-nozenv::icon name="panel-left" />
                    </x-nozenv::button>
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
        <tr><td><code>scripts</code></td><td>End of <code>&lt;body&gt;</code>: the toaster and <code>@@livewireScripts</code>.</td></tr>
    </tbody>
</table>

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
