<p>
    Un checkbox nativo con su etiqueta. Todos los atributos, incluidos <code>name</code>, <code>value</code>, <code>disabled</code>
    y <code>wire:model</code>, se aplican al <code>&lt;input&gt;</code>.
</p>

<h2 id="usage">Uso</h2>

<p>Usa <code>label</code> para texto simple o el slot para contenido con formato, como enlaces.</p>

<x-docs.example name="checkbox.basic" />

<h2 id="errors">Errores de validación</h2>

<p>
    El error del campo se lee del error bag a partir de <code>wire:model</code> o <code>name</code> y se muestra debajo del checkbox.
    Usa <code>error</code> para mostrar tu propio mensaje, como aquí, o <code>:show-error="false"</code> para dejar solo el borde rojo.
</p>

<x-docs.example name="checkbox.error" />

<p>
    Con Livewire, enlázalo a una propiedad booleana: <code>&lt;x-nozenv::checkbox wire:model="terms" label="…" /&gt;</code>. Mira el
    <a href="{{ route('docs.show', 'guides/livewire') }}#forms" wire:navigate>ejemplo de formulario</a>.
</p>

<h2 id="props">Props</h2>

<x-docs.props components="checkbox" />
