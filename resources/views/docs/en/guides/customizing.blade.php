<p>
    Components are loaded from <code>vendor/</code>, so Composer updates bring fixes and new features. When you need a component
    to look or behave differently, copy only that one into your app. The copy wins over the package version, and every other
    component keeps updating.
</p>

<h2 id="publish">Publishing components</h2>

<x-docs.code lang="bash">
    php artisan nozenvui:publish button card
    php artisan nozenvui:publish user-menu --with-dependencies
    php artisan nozenvui:publish            # interactive picker
</x-docs.code>

<p>
    The files are copied to <code>resources/views/vendor/nozenvui/components</code>. Laravel looks there before the package, so
    <code>&lt;x-nozenv::button&gt;</code> now renders your copy, under every alias.
</p>

<ul>
    <li>A component includes its sub-components: <code>card</code> copies <code>card/index</code>, <code>card/header</code>, <code>card/body</code> and <code>card/footer</code>. Use <code>card.header</code> to copy just one file.</li>
    <li>The command lists the components that the selected ones use, such as <code>icon</code> inside <code>button</code>. You don't need to copy them: they keep loading from the package. Pass <code>--with-dependencies</code> to copy them too.</li>
    <li>Existing files are skipped unless you pass <code>--force</code>.</li>
</ul>

<h2 id="editing">Editing a copy</h2>

<p>
    A published file is yours: change the markup, the classes or the props. Inside it, keep referring to other components with the
    <code>nozenv</code> prefix so they resolve to your copies when they exist and to the package otherwise. The props tables in
    this wiki read the files Laravel actually uses, so they show your changes too.
</p>

<x-nozenv::alert class="docs-note" title="Updates">
    Published copies don't receive package updates. Before upgrading, read the
    <a href="{{ route('docs.show', 'guides/changelog') }}" wire:navigate>changelog</a> for changes to the components you copied.
</x-nozenv::alert>

<h2 id="reverting">Going back to the package version</h2>

<p>Delete the published file. The component loads from the package again on the next request.</p>

<h2 id="tags">Other publishable files</h2>

<table>
    <thead>
        <tr><th>Tag</th><th>Publishes</th></tr>
    </thead>
    <tbody>
        <tr><td><code>nozenvui-config</code></td><td><code>config/nozenvui.php</code>, see <a href="{{ route('docs.show', 'guides/configuration') }}" wire:navigate>Configuration</a>.</td></tr>
        <tr><td><code>nozenvui-theme</code></td><td><code>resources/css/nozenvui-theme.css</code>, see <a href="{{ route('docs.show', 'guides/theming') }}#customizing" wire:navigate>Theming</a>.</td></tr>
        <tr><td><code>nozenvui-lang</code></td><td>Translations to <code>lang/vendor/nozenvui</code>, see <a href="{{ route('docs.show', 'guides/localization') }}" wire:navigate>Localization</a>.</td></tr>
        <tr><td><code>nozenvui-views</code></td><td>Every component at once. Prefer <code>nozenvui:publish</code> so the rest keep updating.</td></tr>
    </tbody>
</table>

<x-docs.code lang="bash">php artisan vendor:publish --tag=nozenvui-config</x-docs.code>
