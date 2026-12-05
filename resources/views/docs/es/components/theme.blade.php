<p>
    Tema claro y oscuro, un botón para cambiar entre ellos y una pequeña API de JavaScript. Cómo se definen los colores y cómo
    cambiarlos se explica en <a href="{{ route('docs.show', 'guides/theming') }}" wire:navigate>Temas</a>.
</p>

<h2 id="script">Script del tema</h2>

<p>
    <code>&lt;x-nozenv::theme.script /&gt;</code> pone la clase <code>light</code> o <code>dark</code> en <code>&lt;html&gt;</code>
    antes del primer pintado, así que las páginas nunca parpadean con el tema equivocado. Los
    <a href="{{ route('docs.show', 'components/layouts') }}" wire:navigate>layouts</a> incluidos ya lo tienen; con un layout propio,
    colócalo en el <code>&lt;head&gt;</code>. También vuelve a aplicar el tema después de cada <code>wire:navigate</code> y cuando
    cambia la preferencia del sistema operativo.
</p>

<h2 id="toggle">Selector</h2>

<p>
    Recorre sistema, claro y oscuro. La elección se guarda en <code>localStorage</code>. Su etiqueta está traducida.
</p>

<x-docs.example name="theme.toggle" />

<h2 id="api">API de JavaScript</h2>

<p>
    <code>window.Nozenvui.theme</code> tiene <code>get()</code> y <code>set(theme)</code>. Cada cambio despacha el evento de ventana
    <code>nozenvui-theme-changed</code> con el tema nuevo, lo que mantiene sincronizados todos los selectores de la página.
</p>

<x-docs.example name="theme.api" />

<x-docs.code lang="js">
    window.Nozenvui.theme.get();        // 'system' | 'light' | 'dark'
    window.Nozenvui.theme.set('dark');

    window.addEventListener('nozenvui-theme-changed', (event) => {
        console.log(event.detail.theme);
    });
</x-docs.code>

<h2 id="props">Props</h2>

<x-docs.props components="theme.toggle" />
