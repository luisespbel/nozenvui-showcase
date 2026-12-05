<p>
    nozenvui is a regular Laravel package installed with Composer from its GitHub repository.
    The service provider is registered automatically through package discovery.
</p>

<h2 id="requirements">Requirements</h2>

<table>
    <thead>
        <tr><th>Dependency</th><th>Version</th></tr>
    </thead>
    <tbody>
        <tr><td>PHP</td><td>8.3+</td></tr>
        <tr><td>Laravel</td><td>12.x, 13.x</td></tr>
        <tr><td>Tailwind CSS</td><td>4.x</td></tr>
        <tr><td>Alpine.js</td><td>3.x with the <code>anchor</code> and <code>focus</code> plugins (bundled with Livewire)</td></tr>
        <tr><td>Livewire</td><td>3.6+ or 4.x, optional</td></tr>
    </tbody>
</table>

<h2 id="from-github">From GitHub</h2>

<p>Add the repository to your application's <code>composer.json</code>:</p>

<x-docs.code lang="json">
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/LuisEspBel/nozenvui"
        }
    ]
</x-docs.code>

<p>Then require the current beta:</p>

<x-docs.code lang="bash">composer require luisespbel/nozenvui:^0.1@beta</x-docs.code>

<x-nozenv::alert class="docs-note" title="Why @beta?">
    The current release is <code>v{{ \App\Docs\Package::version() }}</code>. The <code>@beta</code> flag lets Composer install it
    without lowering your project's <code>minimum-stability</code>. Once <code>v0.1.0</code> is out, <code>^0.1</code> is enough.
</x-nozenv::alert>

<p>The repository is private, so Composer needs a GitHub token once per machine or CI runner:</p>

<x-docs.code lang="bash">composer config --global github-oauth.github.com <token></x-docs.code>

<h2 id="local-development">Local development</h2>

<p>
    To work on the package and an application side by side, point Composer at your local checkout with a
    <strong>path repository</strong>. Changes in the package show up immediately through the symlink.
    This wiki is installed exactly this way.
</p>

<x-docs.code lang="json">
    "repositories": [
        {
            "type": "path",
            "url": "../nozenvui",
            "options": { "symlink": true }
        }
    ]
</x-docs.code>

<x-docs.code lang="bash">composer require luisespbel/nozenvui:^0.1@dev</x-docs.code>

<p>
    The package's <code>main</code> branch is aliased as <code>0.1.x-dev</code>, so <code>^0.1@dev</code> resolves to your
    local checkout while keeping a SemVer constraint.
</p>

<h2 id="next-steps">Next steps</h2>

<p>
    Wire the stylesheet and scripts into your application in <a href="{{ route('docs.show', 'getting-started/setup') }}" wire:navigate>Setup</a>.
</p>
