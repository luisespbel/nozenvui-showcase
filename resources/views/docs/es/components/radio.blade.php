<p>
    Un radio nativo con su etiqueta. Da a todos los radios de un grupo el mismo <code>name</code> o <code>wire:model</code>.
</p>

<h2 id="usage">Uso</h2>

<x-docs.example name="radio.basic" />

<h2 id="errors">Errores de validación</h2>

<p>
    Un grupo tiene un solo mensaje pero varios radios, así que los radios solo muestran el estilo de error. Muestra el mensaje una
    vez, después del grupo, con <code>&lt;x-nozenv::error for="plan" /&gt;</code>. Con <code>wire:model</code> o <code>name</code>,
    ambos leen el error bag; este ejemplo pasa los mensajes directamente.
</p>

<x-docs.example name="radio.error" />

<h2 id="props">Props</h2>

<x-docs.props components="radio" />
