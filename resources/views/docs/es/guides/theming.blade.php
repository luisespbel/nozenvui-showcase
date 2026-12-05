<p>
    Los componentes nunca usan colores de Tailwind directamente, como <code>zinc-900</code>. Usan un pequeño conjunto de
    <strong>tokens de diseño</strong>: variables CSS con un valor para el tema claro y otro para el oscuro. Si cambias un token,
    todos los componentes lo siguen.
</p>

<h2 id="light-dark">Claro y oscuro</h2>

<p>
    El tema sigue una clase <code>light</code> o <code>dark</code> en <code>&lt;html&gt;</code>, que el
    <a href="{{ route('docs.show', 'components/theme') }}" wire:navigate>script del tema</a> aplica antes del primer pintado. Los
    visitantes eligen tema con <code>&lt;x-nozenv::theme.toggle /&gt;</code>; mientras no lo hagan, se usa la preferencia del sistema
    operativo. Cambia ese valor por defecto con <code>theme.default</code> en la
    <a href="{{ route('docs.show', 'guides/configuration') }}" wire:navigate>configuración</a>.
</p>

<p>
    <code>nozenvui.css</code> también hace que la variante <code>dark:</code> de Tailwind siga la misma clase, así que tus propias
    utilidades <code>dark:</code> se mantienen sincronizadas con el selector.
</p>

<x-nozenv::alert variant="warning" class="docs-note" title="Aplica el tema solo en <html>">
    Los colores se declaran con <code>light-dark()</code>, que el minificador de CSS de Vite reescribe para navegadores antiguos.
    La versión reescrita resuelve los colores en la raíz, así que una clase <code>dark</code> en un elemento interior no tiene efecto.
</x-nozenv::alert>

<h2 id="tokens">Tokens</h2>

<p>Cambia el tema con el selector de la barra superior para ver los dos valores de cada token.</p>

@include('docs.partials.tokens')

<p>
    Todos los tokens están disponibles como utilidades de Tailwind con el prefijo <code>nz</code>, incluidos los modificadores de
    opacidad: <code>bg-nz-surface</code>, <code>text-nz-muted</code>, <code>border-nz-border</code>, <code>bg-nz-accent/10</code>,
    <code>stroke-nz-chart-2</code>. Otros dos tokens definen la forma y la tipografía: <code>rounded-nz</code>
    (<code>--nz-radius</code>) y <code>font-nz</code> (<code>--nz-font-mono</code>).
</p>

<x-docs.code>
    @verbatim
        <div class="bg-nz-surface border border-nz-border rounded-nz p-4 font-nz">
            <p class="text-nz-fg">Deploy finished</p>
            <p class="text-nz-subtle text-xs">2 minutes ago</p>
        </div>
    @endverbatim
</x-docs.code>

<table>
    <thead>
        <tr><th>Token</th><th>Uso</th></tr>
    </thead>
    <tbody>
        <tr><td><code>bg</code>, <code>surface</code>, <code>elevated</code></td><td>Fondo de la página; tarjetas y campos; fondos de hover y activos.</td></tr>
        <tr><td><code>border</code>, <code>border-strong</code>, <code>ring</code></td><td>Separadores; bordes de controles; bordes con foco.</td></tr>
        <tr><td><code>overlay</code></td><td>Fondo de los modales y de la barra lateral en móvil.</td></tr>
        <tr><td><code>fg</code>, <code>muted</code>, <code>subtle</code>, <code>faint</code></td><td>Texto, de los títulos a los placeholders.</td></tr>
        <tr><td><code>accent</code>, <code>success</code>, <code>warning</code>, <code>destructive</code></td><td>Colores de intención para botones, badges, alertas y toasts.</td></tr>
        <tr><td><code>chart-1</code> … <code>chart-5</code></td><td>Series de las gráficas <code>cyan</code>, <code>violet</code>, <code>emerald</code>, <code>amber</code> y <code>rose</code>.</td></tr>
    </tbody>
</table>

<h2 id="customizing">Personalizar los tokens</h2>

<p>Publica el archivo del tema:</p>

<x-docs.code lang="bash">php artisan vendor:publish --tag=nozenvui-theme</x-docs.code>

<p>
    Crea <code>resources/css/nozenvui-theme.css</code> con todos los tokens comentados. Impórtalo después de
    <code>nozenvui.css</code> (el instalador lo hace por ti) y descomenta los que quieras cambiar. Cada color lleva un valor claro y
    uno oscuro:
</p>

<x-docs.code lang="css" filename="resources/css/nozenvui-theme.css">
    :root {
        --nz-accent: light-dark(#7c3aed, #a78bfa);
        --nz-radius: 6px;
        --nz-font-mono: 'JetBrains Mono', ui-monospace, monospace;
    }
</x-docs.code>

<x-docs.code lang="css" filename="resources/css/app.css">
    @import 'tailwindcss';
    @import '../../vendor/luisespbel/nozenvui/resources/css/nozenvui.css';
    @import './nozenvui-theme.css';
</x-docs.code>

<p>
    Para cambiar un componente concreto más allá de sus tokens, cópialo a tu aplicación como se explica en
    <a href="{{ route('docs.show', 'guides/customizing') }}" wire:navigate>Personalización</a>.
</p>
