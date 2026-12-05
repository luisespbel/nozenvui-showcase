<p>
    Un desplegable que muestra sus opciones como una rejilla: iconos, colores o cualquier cosa pequeña. <code>icon-picker</code> y
    <code>color-picker</code> cubren los dos casos habituales; con <code>picker</code> y <code>picker.option</code> construyes
    cualquier otro.
</p>

<h2 id="livewire">Iconos y colores</h2>

<p>El color elegido en el primero tiñe la rejilla del segundo, mediante <code>wire:model.live</code>:</p>

<x-docs.example name="picker.livewire" :files="['resources/views/components/demos/⚡picker.blade.php']" />

<ul>
    <li>
        Se enlaza con <code>x-modelable</code>, igual que el <a href="{{ route('docs.show', 'components/combobox') }}" wire:navigate>combobox</a>,
        así que funcionan <code>wire:model</code> y <code>x-model</code>. Pasa también <code>value</code> para que el servidor pinte
        la selección. Sin enlace, <code>name</code> añade un input oculto para formularios clásicos.
    </li>
    <li>
        Guarda los colores como nombres de token. Un valor de <code>color-picker</code> que no sea un token se pinta con una muestra
        neutra. Consulta <a href="{{ route('docs.show', 'components/icon-tile') }}" wire:navigate>icon tile</a> para ver los colores.
    </li>
    <li>Un <code>id</code> va al disparador, así que <code>&lt;x-nozenv::label for="…"&gt;</code> funciona.</li>
</ul>

<h2 id="custom">Picker propio</h2>

<p>
    Cada <code>picker.option</code> recibe un <code>value</code> y un <code>label</code>, que es su nombre accesible y su tooltip.
    El slot <code>preview</code> es lo que muestra el disparador cerrado: dale a cada opción un elemento con
    <code>x-show="selected == 'valor'"</code> y <code>x-cloak</code>. <code>columns</code> define el ancho de la rejilla.
</p>

<x-docs.example name="picker.custom" />

<h2 id="modal">Dentro de un modal</h2>

<x-docs.example name="picker.modal" />

<p>
    Las flechas, <kbd>Inicio</kbd> y <kbd>Fin</kbd> mueven el foco por la rejilla. <kbd>Tab</kbd> la cierra y pasa al campo
    siguiente. <kbd>Escape</kbd> cierra solo el picker, no el modal que lo contiene.
</p>

<h2 id="props">Props</h2>

<x-docs.props :components="['picker', 'picker.option', 'icon-picker', 'color-picker']" />
