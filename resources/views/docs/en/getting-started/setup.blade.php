<p>
    After installing the package, connect its stylesheet to your Tailwind build and make sure Alpine.js is available. The
    installer does both.
</p>

<h2 id="installer">Run the installer</h2>

<x-docs.code lang="bash">
    php artisan nozenvui:install
    npm run build
</x-docs.code>

<ol>
    <li>It imports <code>nozenvui.css</code> right after <code>@import 'tailwindcss';</code> in <code>resources/css/app.css</code>.</li>
    <li>If Livewire is <strong>not</strong> installed, it offers to add Alpine.js with the <code>anchor</code> and <code>focus</code> plugins to <code>resources/js/app.js</code> and tells you which npm packages to install. Livewire already bundles them.</li>
    <li>It optionally publishes the <a href="{{ route('docs.show', 'guides/theming') }}#customizing" wire:navigate>theme file</a> and the <a href="{{ route('docs.show', 'guides/configuration') }}" wire:navigate>config file</a>.</li>
</ol>

<p>Running it again is safe: it never adds the same import twice.</p>

<h2 id="manual">Manual setup</h2>

<h3 id="stylesheet">1. Stylesheet</h3>

<p>
    One import registers the component views as Tailwind sources and adds the design tokens and the <code>nz</code> utilities.
    It must come after Tailwind:
</p>

<x-docs.code lang="css" filename="resources/css/app.css">
    @import 'tailwindcss';
    @import '../../vendor/luisespbel/nozenvui/resources/css/nozenvui.css';
</x-docs.code>

<h3 id="alpine">2. Alpine.js</h3>

<p>Skip this step if you use Livewire. Otherwise install Alpine with its anchor and focus plugins:</p>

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
    The bundled <a href="{{ route('docs.show', 'components/layouts') }}" wire:navigate>layouts</a> are ready to use. With your own
    layout, add the theme script to <code>&lt;head&gt;</code> and the toaster once before <code>&lt;/body&gt;</code>:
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

<x-nozenv::alert variant="warning" class="docs-note" title="Livewire pages">
    Livewire only injects its assets, and Alpine with them, on pages that render a Livewire component. If your layout also serves
    plain Blade pages, add <code>@@livewireStyles</code> and <code>@@livewireScripts</code>. See the
    <a href="{{ route('docs.show', 'guides/livewire') }}#assets" wire:navigate>Livewire guide</a>.
</x-nozenv::alert>

<h2 id="check">Check that it works</h2>

<p>Render a button and a modal on any page. If the modal opens and the button has the terminal style, you are ready.</p>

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
