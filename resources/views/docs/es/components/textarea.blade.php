<p>
    Un campo de texto de varias líneas con la misma gestión de errores que el
    <a href="{{ route('docs.show', 'components/input') }}" wire:navigate>input</a>. Todos los atributos que pases van al
    <code>&lt;textarea&gt;</code>, y el slot por defecto es su valor inicial.
</p>

<h2 id="usage">Uso</h2>

<p><code>rows</code> define cuántas líneas se ven: tres por defecto.</p>

<x-docs.example name="textarea.basic" />

<h2 id="errors">Errores de validación</h2>

<p>
    El mensaje se lee del error bag con el nombre del campo, tomado de <code>wire:model</code> o <code>name</code>. Usa
    <code>error</code> para mostrar un mensaje tú mismo, o <code>:show-error="false"</code> para dejar solo el borde rojo.
</p>

<x-docs.example name="textarea.error" />

<h2 id="props">Props</h2>

<x-docs.props components="textarea" />
