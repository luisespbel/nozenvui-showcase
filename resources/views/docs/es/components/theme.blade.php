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

<h2 id="color">Color de la barra</h2>

<p>
    <code>&lt;x-nozenv::theme.color /&gt;</code> renderiza dos metas <code>theme-color</code>, una por esquema de color, a partir de
    un token del tema: <code>bg</code> por defecto. Los navegadores móviles y las web apps instaladas pintan su barra con él, para que
    combine con la página. Se ve en la interfaz del navegador, no en la página, así que pruébalo en un móvil.
</p>

<x-docs.code>
    @verbatim
        <head>
            <x-nozenv::theme.script />
            <x-nozenv::theme.color />

            {{-- Or match a toolbar that sits on a surface --}}
            <x-nozenv::theme.color token="surface" />
        </head>
    @endverbatim
</x-docs.code>

<p>
    Los layouts incluidos ya lo añaden después de <code>theme.script</code>. El script mantiene las metas al día con el selector: con
    un tema <code>light</code> o <code>dark</code> forzado, las dos toman el valor de ese tema, y con <code>system</code> cada una
    recupera el suyo.
</p>

<p>
    Los valores salen de <code>Nozenvui\Support\ThemeColor</code>, que también puedes usar en PHP, por ejemplo en un
    <a href="{{ route('docs.show', 'guides/theming') }}#manifest" wire:navigate>manifiesto de web app</a>:
</p>

<x-docs.example name="theme.color" />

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

<x-docs.props :components="['theme.color', 'theme.toggle']" />
