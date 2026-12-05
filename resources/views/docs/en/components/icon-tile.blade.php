<p>
    An icon on a tinted square, in the accent, status and chart colors of the theme. Useful for categories in lists, and the cell
    of the <a href="{{ route('docs.show', 'components/picker') }}" wire:navigate>icon picker</a>.
</p>

<h2 id="colors">Colors and sizes</h2>

<x-docs.example name="icon-tile.colors" />

<p>
    When users pick the color, store the token name (<code>chart-2</code>), not a hexadecimal value. The tile then follows the light
    and dark themes, and any change to the tokens.
</p>

<h2 id="props">Props</h2>

<x-docs.props components="icon-tile" />
