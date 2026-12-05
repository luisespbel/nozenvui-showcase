<p>
    Components never use raw Tailwind colors such as <code>zinc-900</code>. They use a small set of <strong>design tokens</strong>:
    CSS variables with a light and a dark value. Change a token and every component follows.
</p>

<h2 id="light-dark">Light and dark</h2>

<p>
    The theme follows a <code>light</code> or <code>dark</code> class on <code>&lt;html&gt;</code>, set by the
    <a href="{{ route('docs.show', 'components/theme') }}" wire:navigate>theme script</a> before the first paint. Visitors pick a
    theme with <code>&lt;x-nozenv::theme.toggle /&gt;</code>; until they do, the OS preference is used. Change that default with
    <code>theme.default</code> in the <a href="{{ route('docs.show', 'guides/configuration') }}" wire:navigate>configuration</a>.
</p>

<p>
    <code>nozenvui.css</code> also makes Tailwind's <code>dark:</code> variant follow the same class, so your own
    <code>dark:</code> utilities stay in sync with the toggle.
</p>

<x-nozenv::alert variant="warning" class="docs-note" title="Set the theme on <html> only">
    Colors are declared with <code>light-dark()</code>, which the CSS minifier used by Vite rewrites for older browsers. The
    rewritten version resolves colors at the root, so a <code>dark</code> class on an inner element has no effect.
</x-nozenv::alert>

<h2 id="tokens">Tokens</h2>

<p>Switch the theme with the toggle in the top bar to see both values of each token.</p>

@include('docs.partials.tokens')

<p>
    Every token is available as a Tailwind utility with the <code>nz</code> prefix, including opacity modifiers:
    <code>bg-nz-surface</code>, <code>text-nz-muted</code>, <code>border-nz-border</code>, <code>bg-nz-accent/10</code>,
    <code>stroke-nz-chart-2</code>. Two more tokens set the shape and the type: <code>rounded-nz</code> (<code>--nz-radius</code>)
    and <code>font-nz</code> (<code>--nz-font-mono</code>).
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
        <tr><th>Token</th><th>Used for</th></tr>
    </thead>
    <tbody>
        <tr><td><code>bg</code>, <code>surface</code>, <code>elevated</code></td><td>Page background; cards and inputs; hover and active backgrounds.</td></tr>
        <tr><td><code>border</code>, <code>border-strong</code>, <code>ring</code></td><td>Dividers; control borders; focus borders.</td></tr>
        <tr><td><code>overlay</code></td><td>Modal and mobile sidebar backdrop.</td></tr>
        <tr><td><code>fg</code>, <code>muted</code>, <code>subtle</code>, <code>faint</code></td><td>Text, from headings to placeholders.</td></tr>
        <tr><td><code>accent</code>, <code>success</code>, <code>warning</code>, <code>destructive</code></td><td>Intent colors for buttons, badges, alerts and toasts.</td></tr>
        <tr><td><code>chart-1</code> … <code>chart-5</code></td><td>Chart series <code>cyan</code>, <code>violet</code>, <code>emerald</code>, <code>amber</code> and <code>rose</code>.</td></tr>
    </tbody>
</table>

<h2 id="customizing">Customizing the tokens</h2>

<p>Publish the theme file:</p>

<x-docs.code lang="bash">php artisan vendor:publish --tag=nozenvui-theme</x-docs.code>

<p>
    It creates <code>resources/css/nozenvui-theme.css</code> with every token commented out. Import it after
    <code>nozenvui.css</code> (the installer does this for you) and uncomment the ones you want to change. Each color takes a light
    and a dark value:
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
    To restyle a single component beyond its tokens, copy it into your app as explained in
    <a href="{{ route('docs.show', 'guides/customizing') }}" wire:navigate>Customizing components</a>.
</p>
