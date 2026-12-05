<p>
    Un campo de texto que filtra una lista de opciones mientras escribes. Elige con el ratón, o pulsa Enter cuando quede una sola
    opción. El botón del final abre la lista o borra la selección.
</p>

<h2 id="usage">Uso</h2>

<p>
    <code>options</code> acepta textos, o arrays con <code>value</code> y <code>label</code> cuando son distintos (por ejemplo, ids).
    <code>value</code> define la selección inicial.
</p>

<x-docs.example name="combobox.basic" />

<h2 id="binding">Enlazar el valor</h2>

<p>
    El combobox no tiene un input nativo al que enlazarse, así que expone su selección con <code>x-modelable</code>. Por eso
    funcionan tanto <code>wire:model</code> como <code>x-model</code>, en ambas direcciones:
</p>

<x-docs.code>
    @verbatim
        <x-nozenv::combobox wire:model.live="country" :options="$countries" />

        <div x-data="{ country: 'Chile' }">
            <x-nozenv::combobox x-model="country" :options="['Chile', 'Mexico']" />
        </div>
    @endverbatim
</x-docs.code>

<p>
    Para enviar un formulario clásico, pasa <code>name</code> y un input oculto con ese nombre guardará el valor. El
    <a href="{{ route('docs.show', 'guides/livewire') }}#forms" wire:navigate>ejemplo de formulario con Livewire</a> también asigna el
    valor desde el servidor.
</p>

<h2 id="errors">Errores de validación</h2>

<x-docs.example name="combobox.error" />

<h2 id="translations">Traducciones</h2>

<p>
    El placeholder por defecto ("Buscar...") y el mensaje de lista vacía ("Sin resultados para") están traducidos. Consulta
    <a href="{{ route('docs.show', 'guides/localization') }}" wire:navigate>Idiomas</a>.
</p>

<h2 id="props">Props</h2>

<x-docs.props components="combobox" />
