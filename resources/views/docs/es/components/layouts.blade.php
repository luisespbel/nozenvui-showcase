<p>
    Dos documentos HTML completos sobre los que construir páginas. Ambos toman el atributo <code>lang</code> del idioma de la
    aplicación, incluyen el <a href="{{ route('docs.show', 'components/theme') }}" wire:navigate>script del tema</a> y forman el
    <code>&lt;title&gt;</code> como <code>"{título} — {nombre de la app}"</code>.
</p>

<h2 id="app">Layout de aplicación</h2>

<p>
    Una barra lateral, una barra superior y un área principal con scroll. En pantallas grandes la barra lateral está abierta; en
    pantallas pequeñas se desliza sobre el contenido con un fondo oscuro. El layout expone la variable de Alpine
    <code>sidebarOpen</code> a todo lo que contiene, así que un botón de la barra superior puede abrirla y cerrarla. Esta wiki está
    construida sobre él.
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
        <tr><th>Slot</th><th>Contenido</th></tr>
    </thead>
    <tbody>
        <tr><td><code>head</code></td><td>Final del <code>&lt;head&gt;</code>: <code>@@vite</code>, <code>@@livewireStyles</code>, etiquetas meta.</td></tr>
        <tr><td><code>sidebar</code></td><td>Normalmente una <a href="{{ route('docs.show', 'components/navigation') }}#sidebar" wire:navigate>barra lateral</a>. Omítelo en páginas sin ella.</td></tr>
        <tr><td><code>nav</code></td><td>Barra superior, normalmente un <code>nav</code>.</td></tr>
        <tr><td>default</td><td>Contenido de la página, dentro de un <code>&lt;main&gt;</code> con scroll. No tiene padding, así que añade el tuyo.</td></tr>
        <tr><td><code>scripts</code></td><td>Final del <code>&lt;body&gt;</code>: el toaster y <code>@@livewireScripts</code>.</td></tr>
    </tbody>
</table>

<h2 id="auth">Layout de autenticación</h2>

<p>Una columna estrecha y centrada para las páginas de inicio de sesión, registro y contraseña.</p>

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

<p>Sus slots son <code>head</code>, <code>logo</code>, el slot por defecto, <code>footer</code> y <code>scripts</code>.</p>

<h2 id="livewire">Usarlos como layouts de Livewire</h2>

<p>
    Ambos son componentes anónimos, así que un componente de Livewire de página completa puede usarlos como cualquier otro layout.
    No olvides añadir los assets de Livewire en los slots <code>head</code> y <code>scripts</code>, como se explica en la
    <a href="{{ route('docs.show', 'guides/livewire') }}#assets" wire:navigate>guía de Livewire</a>.
</p>

<h2 id="props">Props</h2>

<x-docs.props :components="['layout.app', 'layout.auth']" />
