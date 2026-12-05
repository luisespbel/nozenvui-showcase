<p>
    Un <code>&lt;select&gt;</code> nativo. Escribe las opciones en el slot como siempre, incluidos los <code>&lt;optgroup&gt;</code>.
    Para listas largas que necesitan filtrarse, usa el <a href="{{ route('docs.show', 'components/combobox') }}" wire:navigate>combobox</a>.
</p>

<h2 id="usage">Uso</h2>

<p><code>placeholder</code> añade una primera opción desactivada que queda seleccionada hasta que se elige un valor.</p>

<x-docs.example name="select.basic" />

<h2 id="errors">Errores de validación</h2>

<p>
    Igual que en <a href="{{ route('docs.show', 'components/input') }}#errors" wire:navigate>input</a>: el mensaje se lee del error
    bag con <code>wire:model</code> o <code>name</code>, o se pasa con <code>error</code>.
</p>

<x-docs.example name="select.error" />

<h2 id="props">Props</h2>

<x-docs.props components="select" />
