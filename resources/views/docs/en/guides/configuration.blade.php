<p>The defaults work for most apps. To change them, publish the config file:</p>

<x-docs.code lang="bash">php artisan vendor:publish --tag=nozenvui-config</x-docs.code>

<x-docs.code lang="php" filename="config/nozenvui.php">
    return [
        'aliases' => ['nz'],

        'theme' => [
            'default' => 'system',
            'storage_key' => 'nozenvui.theme',
        ],

        'toast' => [
            'event' => 'toast',
            'session_key' => 'nozenvui.toasts',
            'duration' => 4000,
            'position' => 'bottom-right',
        ],

        'icons' => [
            'prefix' => 'lucide',
        ],
    ];
</x-docs.code>

<h2 id="aliases">aliases</h2>

<p>
    Extra prefixes for the components. With the default, <code>&lt;x-nz::button&gt;</code> is the same as
    <code>&lt;x-nozenv::button&gt;</code>. Add a prefix such as <code>'ui'</code> to write <code>&lt;x-ui::button&gt;</code>, or use
    an empty array to keep only <code>nozenv</code>.
</p>

<h2 id="theme">theme</h2>

<table>
    <thead>
        <tr><th>Key</th><th>Description</th></tr>
    </thead>
    <tbody>
        <tr><td><code>default</code></td><td>Theme used until the visitor picks one: <code>system</code>, <code>light</code> or <code>dark</code>.</td></tr>
        <tr><td><code>storage_key</code></td><td><code>localStorage</code> key where the visitor's choice is saved. Change it if two apps share a domain.</td></tr>
    </tbody>
</table>

<h2 id="toast">toast</h2>

<table>
    <thead>
        <tr><th>Key</th><th>Description</th></tr>
    </thead>
    <tbody>
        <tr><td><code>event</code></td><td>Window event the <a href="{{ route('docs.show', 'components/toaster') }}" wire:navigate>toaster</a> listens to. Also used by <code>$this-&gt;toast()</code>.</td></tr>
        <tr><td><code>session_key</code></td><td>Session key where <code>Toast::flash()</code> stores toasts for the next page.</td></tr>
        <tr><td><code>duration</code></td><td>Milliseconds a toast stays visible when it doesn't set its own <code>duration</code>.</td></tr>
        <tr><td><code>position</code></td><td>Where toasts appear: <code>top-left</code>, <code>top-center</code>, <code>top-right</code>, <code>bottom-left</code>, <code>bottom-center</code> or <code>bottom-right</code>. The <code>position</code> prop of the toaster overrides it.</td></tr>
    </tbody>
</table>

<h2 id="icons">icons</h2>

<p>
    <code>prefix</code> is the Blade Icons set used by <a href="{{ route('docs.show', 'components/icon') }}" wire:navigate>icon</a>
    and, through it, by every component. The package depends on the Lucide set, so <code>lucide</code> works out of the box.
</p>
