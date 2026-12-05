<p>
    Un campo de texto. Todos los atributos que pases, como <code>name</code>, <code>placeholder</code>, <code>required</code> o
    <code>wire:model.blur</code>, se aplican al <code>&lt;input&gt;</code>.
</p>

<h2 id="usage">Uso</h2>

<x-docs.example name="input.basic" />

<h2 id="affixes">Prefijo y sufijo</h2>

<p>Textos cortos dentro del campo, como una moneda o una unidad. El espaciado se ajusta solo.</p>

<x-docs.example name="input.affixes" />

<h2 id="errors">Errores de validación</h2>

<p>
    El mensaje se lee del error bag con el nombre del campo, tomado de <code>wire:model</code> o <code>name</code>, incluidos nombres
    anidados como <code>items.0.name</code>. El campo recibe <code>aria-invalid</code> y un borde rojo. Usa <code>error</code> para
    mostrar un mensaje tú mismo, o <code>:show-error="false"</code> para dejar solo el borde.
</p>

<x-docs.example name="input.error" />

<p>
    Acompáñalo de un <a href="{{ route('docs.show', 'components/label') }}" wire:navigate>label</a> con atributos
    <code>for</code> e <code>id</code> que coincidan.
</p>

<h2 id="props">Props</h2>

<x-docs.props components="input" />
