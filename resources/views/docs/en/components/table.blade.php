<p>
    A data table with a header row and an optional striped body. It scrolls horizontally on narrow screens.
</p>

<h2 id="usage">Usage</h2>

<p>
    Put the column headings in the <code>header</code> slot and the rows in the default slot. <code>align="right"</code> on
    <code>table.head</code> and <code>table.cell</code> lines up numbers; <code>striped</code> shades every other row.
</p>

<x-docs.example name="table.basic" />

<h2 id="links">Clickable rows</h2>

<p>
    <code>href</code> on a row turns the whole row into a link. Inside a Livewire loop, add <code>wire:key</code> to each row.
</p>

<x-docs.example name="table.links" />

<h2 id="props">Props</h2>

<x-docs.props :components="['table', 'table.row', 'table.head', 'table.cell']" />
