<p>
    Un icono sobre un cuadro teñido, con los colores de acento, de estado y de gráficas del tema. Sirve para categorías en listas, y
    es la celda del <a href="{{ route('docs.show', 'components/picker') }}" wire:navigate>selector de iconos</a>.
</p>

<h2 id="colors">Colores y tamaños</h2>

<x-docs.example name="icon-tile.colors" />

<p>
    Cuando el usuario elige el color, guarda el nombre del token (<code>chart-2</code>), no un valor hexadecimal. Así el cuadro sigue
    los temas claro y oscuro, y cualquier cambio en los tokens.
</p>

<h2 id="props">Props</h2>

<x-docs.props components="icon-tile" />
