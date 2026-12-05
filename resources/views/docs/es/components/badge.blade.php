<p>
    Una etiqueta pequeña para estados, contadores y versiones. Su texto nunca se parte en dos líneas, así que se lee bien en tablas
    y columnas estrechas.
</p>

<h2 id="variants">Variantes</h2>

<x-docs.example name="badge.variants" />

<p>
    Elige la variante a partir de tus datos en lugar de escribirla a mano, como en el ejemplo de la
    <a href="{{ route('docs.show', 'components/table') }}" wire:navigate>tabla</a>:
    <code>:variant="$statuses[$service->status]"</code>.
</p>

<h2 id="props">Props</h2>

<x-docs.props components="badge" />
