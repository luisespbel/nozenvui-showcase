<p>
    Los componentes se cargan desde <code>vendor/</code>, así que las actualizaciones de Composer traen correcciones y novedades.
    Cuando necesites que un componente se vea o se comporte distinto, copia solo ese a tu aplicación. La copia tiene prioridad sobre
    la versión del paquete, y el resto de componentes se sigue actualizando.
</p>

<h2 id="publish">Publicar componentes</h2>

<x-docs.code lang="bash">
    php artisan nozenvui:publish button card
    php artisan nozenvui:publish user-menu --with-dependencies
    php artisan nozenvui:publish            # interactive picker
</x-docs.code>

<p>
    Los archivos se copian a <code>resources/views/vendor/nozenvui/components</code>. Laravel busca ahí antes que en el paquete, así
    que <code>&lt;x-nozenv::button&gt;</code> pasa a renderizar tu copia, con cualquier alias.
</p>

<ul>
    <li>Un componente incluye sus subcomponentes: <code>card</code> copia <code>card/index</code>, <code>card/header</code>, <code>card/body</code> y <code>card/footer</code>. Usa <code>card.header</code> para copiar un solo archivo.</li>
    <li>El comando lista los componentes que usan los seleccionados, como <code>icon</code> dentro de <code>button</code>. No hace falta copiarlos: siguen cargándose desde el paquete. Pasa <code>--with-dependencies</code> para copiarlos también.</li>
    <li>Los archivos que ya existen se omiten, salvo que pases <code>--force</code>.</li>
</ul>

<h2 id="editing">Editar una copia</h2>

<p>
    Un archivo publicado es tuyo: cambia el marcado, las clases o las props. Dentro de él, sigue usando el prefijo
    <code>nozenv</code> para referirte a otros componentes, así se resuelven a tus copias cuando existen y al paquete cuando no. Las
    tablas de props de esta wiki leen los archivos que Laravel usa realmente, así que también muestran tus cambios.
</p>

<x-nozenv::alert class="docs-note" title="Actualizaciones">
    Las copias publicadas no reciben las actualizaciones del paquete. Antes de actualizar, revisa en el
    <a href="{{ route('docs.show', 'guides/changelog') }}" wire:navigate>changelog</a> los cambios de los componentes que copiaste.
</x-nozenv::alert>

<h2 id="reverting">Volver a la versión del paquete</h2>

<p>Borra el archivo publicado. En la siguiente petición, el componente vuelve a cargarse desde el paquete.</p>

<h2 id="tags">Otros archivos publicables</h2>

<table>
    <thead>
        <tr><th>Tag</th><th>Publica</th></tr>
    </thead>
    <tbody>
        <tr><td><code>nozenvui-config</code></td><td><code>config/nozenvui.php</code>, ver <a href="{{ route('docs.show', 'guides/configuration') }}" wire:navigate>Configuración</a>.</td></tr>
        <tr><td><code>nozenvui-theme</code></td><td><code>resources/css/nozenvui-theme.css</code>, ver <a href="{{ route('docs.show', 'guides/theming') }}#customizing" wire:navigate>Temas</a>.</td></tr>
        <tr><td><code>nozenvui-lang</code></td><td>Traducciones en <code>lang/vendor/nozenvui</code>, ver <a href="{{ route('docs.show', 'guides/localization') }}" wire:navigate>Idiomas</a>.</td></tr>
        <tr><td><code>nozenvui-views</code></td><td>Todos los componentes de una vez. Es mejor <code>nozenvui:publish</code>, para que el resto se siga actualizando.</td></tr>
    </tbody>
</table>

<x-docs.code lang="bash">php artisan vendor:publish --tag=nozenvui-config</x-docs.code>
