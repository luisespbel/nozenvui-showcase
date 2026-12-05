<p>
    nozenvui es un paquete de Laravel que se instala con Composer desde su repositorio de GitHub.
    El service provider se registra solo gracias al package discovery.
</p>

<h2 id="requirements">Requisitos</h2>

<table>
    <thead>
        <tr><th>Dependencia</th><th>Versión</th></tr>
    </thead>
    <tbody>
        <tr><td>PHP</td><td>8.3+</td></tr>
        <tr><td>Laravel</td><td>12.x, 13.x</td></tr>
        <tr><td>Tailwind CSS</td><td>4.x</td></tr>
        <tr><td>Alpine.js</td><td>3.x con los plugins <code>anchor</code> y <code>focus</code> (incluidos en Livewire)</td></tr>
        <tr><td>Livewire</td><td>3.6+ o 4.x, opcional</td></tr>
    </tbody>
</table>

<h2 id="from-github">Desde GitHub</h2>

<p>Añade el repositorio al <code>composer.json</code> de tu aplicación:</p>

<x-docs.code lang="json">
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/LuisEspBel/nozenvui"
        }
    ]
</x-docs.code>

<p>Después instala la beta actual:</p>

<x-docs.code lang="bash">composer require luisespbel/nozenvui:^0.1@beta</x-docs.code>

<x-nozenv::alert class="docs-note" title="¿Por qué @beta?">
    La versión actual es <code>v{{ \App\Docs\Package::version() }}</code>. El flag <code>@beta</code> permite que Composer la instale
    sin bajar el <code>minimum-stability</code> de tu proyecto. Cuando salga <code>v0.1.0</code>, bastará con <code>^0.1</code>.
</x-nozenv::alert>

<p>El repositorio es privado, así que Composer necesita un token de GitHub una vez por máquina o runner de CI:</p>

<x-docs.code lang="bash">composer config --global github-oauth.github.com <token></x-docs.code>

<h2 id="local-development">Desarrollo local</h2>

<p>
    Para trabajar en el paquete y en una aplicación a la vez, apunta Composer a tu copia local con un
    <strong>path repository</strong>. Los cambios del paquete se ven al instante gracias al symlink.
    Esta wiki está instalada exactamente así.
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
    La rama <code>main</code> del paquete tiene el alias <code>0.1.x-dev</code>, así que <code>^0.1@dev</code> resuelve a tu
    copia local sin renunciar a una restricción SemVer.
</p>

<h2 id="next-steps">Siguientes pasos</h2>

<p>
    Conecta la hoja de estilos y los scripts en tu aplicación en <a href="{{ route('docs.show', 'getting-started/setup') }}" wire:navigate>Configuración inicial</a>.
</p>
