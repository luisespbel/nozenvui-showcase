<p>
    Alterna entre unas pocas vistas o tipos, como gastos e ingresos. Es un grupo de radios nativos con aspecto de botones, así que
    las flechas del teclado mueven la selección y no hay que gestionar el estado activo.
</p>

<h2 id="livewire">Con Livewire</h2>

<p>
    <code>wire:model</code> y <code>x-model</code> van a los radios; el resto de atributos, al grupo. Usa <code>.live</code> para
    actualizar con cada cambio, y <code>#[Url]</code> para mantener la selección en la barra de direcciones.
</p>

<x-docs.example name="segmented.livewire" :files="['resources/views/components/demos/⚡segmented.blade.php']" />

<p>
    Pasa también <code>value</code> al enlazarlo, para que el servidor pinte la selección antes de que Livewire hidrate la página.
    <code>label</code> es el nombre accesible del grupo.
</p>

<h2 id="overflow">Muchas opciones</h2>

<p>Si las opciones no caben, hace scroll horizontal dentro de su propio ancho en lugar de desbordar la página, incluso en 320&nbsp;px.</p>

<x-docs.example name="segmented.scroll" />

<h2 id="props">Props</h2>

<x-docs.props components="segmented" />
