<p>
    Una tabla de datos con fila de encabezado y, opcionalmente, filas alternas sombreadas. En pantallas estrechas tiene scroll
    horizontal.
</p>

<h2 id="usage">Uso</h2>

<p>
    Pon los encabezados de columna en el slot <code>header</code> y las filas en el slot por defecto. <code>align="right"</code> en
    <code>table.head</code> y <code>table.cell</code> alinea los números; <code>striped</code> sombrea una fila de cada dos.
</p>

<x-docs.example name="table.basic" />

<h2 id="links">Filas clicables</h2>

<p>
    <code>href</code> en una fila convierte toda la fila en un enlace. Dentro de un bucle de Livewire, añade <code>wire:key</code> a
    cada fila.
</p>

<x-docs.example name="table.links" />

<h2 id="props">Props</h2>

<x-docs.props :components="['table', 'table.row', 'table.head', 'table.cell']" />
