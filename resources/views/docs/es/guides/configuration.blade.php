<p>Los valores por defecto sirven para la mayoría de las aplicaciones. Para cambiarlos, publica el archivo de configuración:</p>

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
    Prefijos adicionales para los componentes. Con el valor por defecto, <code>&lt;x-nz::button&gt;</code> es lo mismo que
    <code>&lt;x-nozenv::button&gt;</code>. Añade un prefijo como <code>'ui'</code> para escribir <code>&lt;x-ui::button&gt;</code>, o
    usa un array vacío para dejar solo <code>nozenv</code>.
</p>

<h2 id="theme">theme</h2>

<table>
    <thead>
        <tr><th>Clave</th><th>Descripción</th></tr>
    </thead>
    <tbody>
        <tr><td><code>default</code></td><td>Tema que se usa hasta que el visitante elige uno: <code>system</code>, <code>light</code> o <code>dark</code>.</td></tr>
        <tr><td><code>storage_key</code></td><td>Clave de <code>localStorage</code> donde se guarda la elección del visitante. Cámbiala si dos aplicaciones comparten dominio.</td></tr>
    </tbody>
</table>

<h2 id="toast">toast</h2>

<table>
    <thead>
        <tr><th>Clave</th><th>Descripción</th></tr>
    </thead>
    <tbody>
        <tr><td><code>event</code></td><td>Evento de ventana que escucha el <a href="{{ route('docs.show', 'components/toaster') }}" wire:navigate>toaster</a>. También lo usa <code>$this-&gt;toast()</code>.</td></tr>
        <tr><td><code>session_key</code></td><td>Clave de sesión donde <code>Toast::flash()</code> guarda los toasts para la página siguiente.</td></tr>
        <tr><td><code>duration</code></td><td>Milisegundos que un toast permanece visible si no define su propio <code>duration</code>.</td></tr>
        <tr><td><code>position</code></td><td>Dónde aparecen los toasts: <code>top-left</code>, <code>top-center</code>, <code>top-right</code>, <code>bottom-left</code>, <code>bottom-center</code> o <code>bottom-right</code>. La prop <code>position</code> del toaster tiene prioridad.</td></tr>
    </tbody>
</table>

<h2 id="icons">icons</h2>

<p>
    <code>prefix</code> es el set de Blade Icons que usa <a href="{{ route('docs.show', 'components/icon') }}" wire:navigate>icon</a>
    y, a través de él, todos los componentes. El paquete depende del set de Lucide, así que <code>lucide</code> funciona sin instalar
    nada más.
</p>
