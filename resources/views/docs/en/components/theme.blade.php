<p>
    Light and dark themes, a toggle to switch between them and a small JavaScript API. How the colors are defined and how to
    change them is explained in <a href="{{ route('docs.show', 'guides/theming') }}" wire:navigate>Theming</a>.
</p>

<h2 id="script">Theme script</h2>

<p>
    <code>&lt;x-nozenv::theme.script /&gt;</code> sets the <code>light</code> or <code>dark</code> class on
    <code>&lt;html&gt;</code> before the first paint, so pages never flash the wrong theme. The bundled
    <a href="{{ route('docs.show', 'components/layouts') }}" wire:navigate>layouts</a> include it; with your own layout, place it in
    <code>&lt;head&gt;</code>. It also re-applies the theme after every <code>wire:navigate</code> and when the OS preference
    changes.
</p>

<h2 id="toggle">Toggle</h2>

<p>
    Cycles through system, light and dark. The choice is saved in <code>localStorage</code>. Its label is translated.
</p>

<x-docs.example name="theme.toggle" />

<h2 id="color">Toolbar color</h2>

<p>
    <code>&lt;x-nozenv::theme.color /&gt;</code> renders two <code>theme-color</code> metas, one per color scheme, from a theme
    token: <code>bg</code> by default. Mobile browsers and installed web apps paint their toolbar with it, so it matches the page.
    It shows in the browser chrome, not in the page, so try it on a phone.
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
    The bundled layouts already include it after <code>theme.script</code>. The script keeps the metas in sync with the toggle: with
    a forced <code>light</code> or <code>dark</code> theme both take that theme's value, and with <code>system</code> each gets its
    own back.
</p>

<p>
    The values come from <code>Nozenvui\Support\ThemeColor</code>, which you can also use in PHP, for example in a
    <a href="{{ route('docs.show', 'guides/theming') }}#manifest" wire:navigate>web app manifest</a>:
</p>

<x-docs.example name="theme.color" />

<h2 id="api">JavaScript API</h2>

<p>
    <code>window.Nozenvui.theme</code> has <code>get()</code> and <code>set(theme)</code>. Every change dispatches a
    <code>nozenvui-theme-changed</code> window event with the new theme, which keeps all toggles on the page in sync.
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
