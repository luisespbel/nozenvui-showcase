<p>
    Después de instalar el paquete, conecta su hoja de estilos a tu compilación de Tailwind y asegúrate de que Alpine.js esté
    disponible. El instalador hace ambas cosas.
</p>

<h2 id="installer">Ejecuta el instalador</h2>

<x-docs.code lang="bash">
    php artisan nozenvui:install
    npm run build
</x-docs.code>

<ol>
    <li>Importa <code>nozenvui.css</code> justo después de <code>@import 'tailwindcss';</code> en <code>resources/css/app.css</code>.</li>
    <li>Si Livewire <strong>no</strong> está instalado, ofrece añadir Alpine.js con los plugins <code>anchor</code> y <code>focus</code> a <code>resources/js/app.js</code> y te dice qué paquetes de npm instalar. Livewire ya los incluye.</li>
    <li>Opcionalmente publica el <a href="{{ route('docs.show', 'guides/theming') }}#customizing" wire:navigate>archivo del tema</a> y el <a href="{{ route('docs.show', 'guides/configuration') }}" wire:navigate>archivo de configuración</a>.</li>
</ol>

<p>Puedes ejecutarlo varias veces: nunca añade el mismo import dos veces.</p>

<h2 id="manual">Configuración manual</h2>

<h3 id="stylesheet">1. Hoja de estilos</h3>

<p>
    Un solo import registra las vistas de los componentes como fuentes de Tailwind y añade los tokens de diseño y las utilidades
    <code>nz</code>. Debe ir después de Tailwind:
</p>

<x-docs.code lang="css" filename="resources/css/app.css">
    @import 'tailwindcss';
    @import '../../vendor/luisespbel/nozenvui/resources/css/nozenvui.css';
</x-docs.code>

<h3 id="alpine">2. Alpine.js</h3>

<p>Sáltate este paso si usas Livewire. Si no, instala Alpine con sus plugins anchor y focus:</p>

<x-docs.code lang="bash">npm install alpinejs @alpinejs/anchor @alpinejs/focus</x-docs.code>

<x-docs.code lang="js" filename="resources/js/app.js">
    import Alpine from 'alpinejs';
    import anchor from '@alpinejs/anchor';
    import focus from '@alpinejs/focus';

    Alpine.plugin(anchor);
    Alpine.plugin(focus);

    window.Alpine = Alpine;
    Alpine.start();
</x-docs.code>

<h3 id="layout">3. Layout</h3>

<p>
    Los <a href="{{ route('docs.show', 'components/layouts') }}" wire:navigate>layouts</a> incluidos están listos para usarse. Con un
    layout propio, añade el script del tema al <code>&lt;head&gt;</code> y el toaster una vez antes de <code>&lt;/body&gt;</code>:
</p>

<x-docs.code>
    @verbatim
        <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
        <head>
            <x-nozenv::theme.script />
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        </head>
        <body class="bg-nz-bg text-nz-fg">
            {{ $slot }}

            <x-nozenv::toaster />
        </body>
        </html>
    @endverbatim
</x-docs.code>

<x-nozenv::alert variant="warning" class="docs-note" title="Páginas con Livewire">
    Livewire solo inyecta sus assets, y con ellos Alpine, en las páginas que renderizan un componente de Livewire. Si tu layout
    también sirve páginas Blade sin Livewire, añade <code>@@livewireStyles</code> y <code>@@livewireScripts</code>. Consulta la
    <a href="{{ route('docs.show', 'guides/livewire') }}#assets" wire:navigate>guía de Livewire</a>.
</x-nozenv::alert>

<h2 id="check">Comprueba que funciona</h2>

<p>Renderiza un botón y un modal en cualquier página. Si el modal se abre y el botón tiene el estilo de terminal, ya está listo.</p>

<x-docs.code>
    @verbatim
        <x-nozenv::modal>
            <x-nozenv::modal.trigger>
                <x-nozenv::button variant="accent">Hello</x-nozenv::button>
            </x-nozenv::modal.trigger>
            <x-nozenv::modal.panel title="nozenvui">
                <x-nozenv::modal.body>It works.</x-nozenv::modal.body>
            </x-nozenv::modal.panel>
        </x-nozenv::modal>
    @endverbatim
</x-docs.code>
