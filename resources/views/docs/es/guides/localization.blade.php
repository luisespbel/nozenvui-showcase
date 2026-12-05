<p>
    Los componentes muestran muy poco texto propio; todo lo demás sale de tus vistas. Esos pocos textos siguen el idioma de la
    aplicación, y el inglés y el español vienen incluidos.
</p>

<x-docs.code lang="php">app()->setLocale('es');</x-docs.code>

<table>
    <thead>
        <tr><th>Clave</th><th>Español</th><th>Lo usa</th></tr>
    </thead>
    <tbody>
        <tr><td><code>close</code></td><td>Cerrar</td><td>Botón de cerrar de <code>modal.panel</code></td></tr>
        <tr><td><code>dismiss</code></td><td>Descartar</td><td>Botones de descartar de <code>alert</code> y <code>toaster</code></td></tr>
        <tr><td><code>toggle_sidebar</code></td><td>Alternar barra lateral</td><td>Etiqueta de <code>sidebar.trigger</code></td></tr>
        <tr><td><code>bottom_navigation</code></td><td>Navegación inferior</td><td>Etiqueta de <code>bottom-nav</code></td></tr>
        <tr><td><code>combobox.placeholder</code></td><td>Buscar...</td><td>Placeholder por defecto de <code>combobox</code></td></tr>
        <tr><td><code>combobox.no_results</code></td><td>Sin resultados para</td><td>Lista vacía de <code>combobox</code></td></tr>
        <tr><td><code>picker.placeholder</code></td><td>Elegir...</td><td>Placeholder por defecto de <code>picker</code></td></tr>
        <tr><td><code>file_upload.label</code></td><td>Arrastra un archivo o haz clic para elegirlo</td><td>Etiqueta por defecto de <code>file-upload</code></td></tr>
        <tr><td><code>file_upload.remove</code>, <code>file_upload.uploading</code></td><td>Quitar archivo, Subiendo archivo</td><td>Botón de quitar y barra de progreso de <code>file-upload</code></td></tr>
        <tr><td><code>file_upload.invalid_type</code></td><td>Tipo de archivo no permitido.</td><td>Archivo soltado que <code>accept</code> rechaza</td></tr>
        <tr><td><code>theme.system</code>, <code>theme.light</code>, <code>theme.dark</code></td><td>Tema del sistema, …</td><td>Etiqueta de <code>theme.toggle</code></td></tr>
    </tbody>
</table>

<p>
    Esta wiki ya está en español: el placeholder del combobox y la etiqueta del selector de tema cambian con el menú de idioma de la
    barra superior.
</p>

<h2 id="customizing">Cambiar los textos o añadir un idioma</h2>

<p>Publica las traducciones:</p>

<x-docs.code lang="bash">php artisan vendor:publish --tag=nozenvui-lang</x-docs.code>

<p>
    Se copian a <code>lang/vendor/nozenvui/{en,es}/ui.php</code>. Edita un archivo para cambiar los textos, o copia una carpeta para
    añadir un idioma, por ejemplo <code>lang/vendor/nozenvui/pt/ui.php</code>. Las claves que omitas se toman del paquete.
</p>

<x-docs.code lang="php" filename="lang/vendor/nozenvui/pt/ui.php">
    return [
        'close' => 'Fechar',
        'dismiss' => 'Dispensar',
        'combobox' => [
            'placeholder' => 'Pesquisar...',
            'no_results' => 'Nenhum resultado para',
        ],
        'theme' => [
            'system' => 'Tema do sistema',
            'light' => 'Tema claro',
            'dark' => 'Tema escuro',
        ],
    ];
</x-docs.code>

<h2 id="your-text">Tus propios textos</h2>

<p>
    Las etiquetas, placeholders y títulos que pasas a los componentes son texto tuyo, así que tradúcelos como siempre:
    <code>&lt;x-nozenv::button&gt;@{{ __('Save') }}&lt;/x-nozenv::button&gt;</code>.
</p>
