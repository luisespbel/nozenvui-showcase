<p>
    Un campo de texto que filtra una lista de opciones mientras escribes, para listas largas como países, usuarios o categorías. El
    botón del final abre la lista o borra la selección.
</p>

<h2 id="usage">Uso</h2>

<p>
    <code>value</code> define la selección. Al abrir un combobox que ya tiene valor se ve la lista completa: solo filtra mientras
    escribes, y sin distinguir acentos.
</p>

<x-docs.example name="combobox.basic" />

<p>
    Se abre con un clic, con las flechas o al escribir, no al recibir el foco, así que tabular por un formulario no despliega cada
    lista. Después, las flechas recorren las opciones, <kbd>Enter</kbd> elige una y <kbd>Tab</kbd> o <kbd>Escape</kbd> cierran la
    lista. Dentro de un <a href="{{ route('docs.show', 'components/modal') }}" wire:navigate>modal</a>, <kbd>Escape</kbd> cierra solo
    la lista. Un texto que no elige nada vuelve a la selección.
</p>

<h2 id="options">Opciones</h2>

<p>
    <code>options</code> acepta una lista de textos, pares <code>valor =&gt; etiqueta</code> como
    <code>$users-&gt;pluck('name', 'id')</code>, o arrays con <code>value</code> y <code>label</code>.
</p>

<x-docs.example name="combobox.options" />

<p>
    El valor se compara como texto, así que <code>5</code> y <code>'5'</code> son la misma opción, venga de la base de datos o de una
    petición.
</p>

<h3 id="groups">Grupos</h3>

<p>
    Añade la clave <code>group</code> a las opciones en array para mostrar un encabezado sobre las opciones consecutivas del mismo
    grupo. Escribe <code>nomina</code>: encuentra <em>Nómina</em>.
</p>

<x-docs.example name="combobox.groups" />

<h2 id="states">Obligatorio y desactivado</h2>

<p>En un campo obligatorio, <code>:clearable="false"</code> quita el botón de borrar. <code>:disabled="true"</code> desactiva el campo.</p>

<x-docs.example name="combobox.states" />

<h2 id="binding">Enlazar el valor</h2>

<p>
    El combobox no tiene un input nativo al que enlazarse, así que expone su selección con <code>x-modelable</code>. Por eso
    funcionan tanto <code>wire:model</code> como <code>x-model</code>, en ambas direcciones. Pasa también <code>value</code> para que
    el servidor pinte la selección antes de hidratar la página.
</p>

<x-docs.code>
    @verbatim
        <x-nozenv::combobox wire:model.live="country" :value="$country" :options="$countries" />

        {{-- A string property cannot hold null: send an empty string when cleared --}}
        <x-nozenv::combobox wire:model="category" :value="$category" :options="$categories" empty-value="" />

        <div x-data="{ country: 'Chile' }">
            <x-nozenv::combobox x-model="country" :options="['Chile', 'Mexico']" />
        </div>
    @endverbatim
</x-docs.code>

<ul>
    <li>Borrar la selección envía <code>empty-value</code>, <code>null</code> por defecto.</li>
    <li>
        La lista se reemplaza sola cuando las opciones cambian tras una actualización de Livewire, mediante un <code>wire:key</code>
        calculado. Si pasas tu propio <code>wire:key</code>, cámbialo cuando cambien las opciones.
    </li>
    <li>
        Para enviar un formulario clásico, pasa <code>name</code> y un input oculto con ese nombre guardará el valor. Un
        <code>id</code> va al input, así que <code>&lt;x-nozenv::label for="…"&gt;</code> funciona.
    </li>
</ul>

<p>
    El <a href="{{ route('docs.show', 'guides/livewire') }}#forms" wire:navigate>ejemplo de formulario con Livewire</a> también
    asigna el valor desde el servidor.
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
