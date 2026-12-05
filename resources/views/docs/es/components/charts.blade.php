<p>
    Gráficas de líneas, de barras y de dona dibujadas como SVG en el servidor: sin librerías de JavaScript ni compilación. Al pasar
    el cursor sobre un punto o una barra se muestra su valor. Los colores salen de los
    <a href="{{ route('docs.show', 'guides/theming') }}" wire:navigate>tokens</a> <code>chart-1</code> … <code>chart-5</code>, así
    que las gráficas siguen el tema claro y el oscuro.
</p>

<h2 id="line">Líneas</h2>

<p>
    Pasa varias <code>series</code>, cada una con <code>name</code>, un <code>color</code> opcional y sus <code>data</code>. Si
    omites el color, se asignan en orden: <code>cyan</code>, <code>violet</code>, <code>emerald</code>, <code>amber</code>,
    <code>rose</code>. Con <code>:area="false"</code> se dibujan solo las líneas.
</p>

<x-docs.example name="charts.line" />

<h2 id="bar">Barras</h2>

<p>
    Para una sola serie, <code>data</code> acepta valores sueltos o pares <code>label</code>/<code>value</code>, y
    <code>legend</code> le da nombre. Con varias series, las barras se agrupan.
</p>

<x-docs.example name="charts.bar" />

<h2 id="donut">Dona</h2>

<p>
    Muestra <code>value</code> como proporción de <code>max</code>. Los textos del centro los defines tú, así que dales el formato que
    necesites; <code>stats</code> o el slot añaden filas debajo de la gráfica.
</p>

<x-docs.example name="charts.donut" />

<h2 id="props">Props</h2>

<x-docs.props :components="['chart.line', 'chart.bar', 'chart.donut']" />
