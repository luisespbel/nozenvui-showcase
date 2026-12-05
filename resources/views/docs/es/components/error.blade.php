<p>
    Un mensaje de validación en color destructivo. <code>input</code>, <code>select</code>, <code>checkbox</code> y
    <code>combobox</code> ya lo muestran por ti, así que solo lo necesitas suelto para grupos de radios, controles propios o un
    mensaje que va en otro lugar.
</p>

<h2 id="usage">Uso</h2>

<p>
    <code>for</code> lee el primer mensaje de un campo del error bag, lo que funciona con Livewire y con formularios clásicos.
    <code>message</code> muestra un texto tuyo. Si no hay mensaje, no se renderiza nada.
</p>

<x-docs.code>
    @verbatim
        <x-nozenv::error for="plan" />
        <x-nozenv::error for="items.0.name" />
    @endverbatim
</x-docs.code>

<x-docs.example name="error.basic" />

<h2 id="props">Props</h2>

<x-docs.props components="error" />
