<p>
    The components render very little text of their own; everything else comes from your views. Those few strings follow the
    application locale, with English and Spanish included.
</p>

<x-docs.code lang="php">app()->setLocale('es');</x-docs.code>

<table>
    <thead>
        <tr><th>Key</th><th>English</th><th>Used by</th></tr>
    </thead>
    <tbody>
        <tr><td><code>close</code></td><td>Close</td><td>Close button of <code>modal.panel</code></td></tr>
        <tr><td><code>dismiss</code></td><td>Dismiss</td><td>Dismiss buttons of <code>alert</code> and <code>toaster</code></td></tr>
        <tr><td><code>toggle_sidebar</code></td><td>Toggle sidebar</td><td>Label of <code>sidebar.trigger</code></td></tr>
        <tr><td><code>bottom_navigation</code></td><td>Bottom navigation</td><td>Label of <code>bottom-nav</code></td></tr>
        <tr><td><code>combobox.placeholder</code></td><td>Search...</td><td>Default <code>combobox</code> placeholder</td></tr>
        <tr><td><code>combobox.no_results</code></td><td>No results for</td><td>Empty <code>combobox</code> list</td></tr>
        <tr><td><code>picker.placeholder</code></td><td>Choose...</td><td>Default <code>picker</code> placeholder</td></tr>
        <tr><td><code>file_upload.label</code></td><td>Drag a file here or click to choose it</td><td>Default <code>file-upload</code> label</td></tr>
        <tr><td><code>file_upload.remove</code>, <code>file_upload.uploading</code></td><td>Remove file, Uploading file</td><td>Remove button and progress bar of <code>file-upload</code></td></tr>
        <tr><td><code>file_upload.invalid_type</code></td><td>File type not allowed.</td><td>Dropped file that <code>accept</code> rejects</td></tr>
        <tr><td><code>theme.system</code>, <code>theme.light</code>, <code>theme.dark</code></td><td>System theme, …</td><td>Label of <code>theme.toggle</code></td></tr>
    </tbody>
</table>

<p>
    Switch this wiki to Spanish with the language menu in the top bar: the combobox placeholder and the theme toggle label change
    with it.
</p>

<h2 id="customizing">Changing the strings or adding a language</h2>

<p>Publish the translations:</p>

<x-docs.code lang="bash">php artisan vendor:publish --tag=nozenvui-lang</x-docs.code>

<p>
    This copies them to <code>lang/vendor/nozenvui/{en,es}/ui.php</code>. Edit a file to change the wording, or copy a folder
    to add a language, for example <code>lang/vendor/nozenvui/pt/ui.php</code>. Keys you leave out fall back to the package.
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

<h2 id="your-text">Your own text</h2>

<p>
    Labels, placeholders and titles you pass to the components are your text, so translate them as usual:
    <code>&lt;x-nozenv::button&gt;@{{ __('Save') }}&lt;/x-nozenv::button&gt;</code>.
</p>
