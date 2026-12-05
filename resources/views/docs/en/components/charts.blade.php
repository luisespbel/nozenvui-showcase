<p>
    Line, bar and donut charts rendered as inline SVG on the server: no JavaScript library and no build step. Hovering a point
    or bar shows its value. Colors come from the <code>chart-1</code> … <code>chart-5</code>
    <a href="{{ route('docs.show', 'guides/theming') }}" wire:navigate>tokens</a>, so charts follow the light and dark themes.
</p>

<h2 id="line">Line</h2>

<p>
    Pass several <code>series</code> with a <code>name</code>, an optional <code>color</code> and their <code>data</code>.
    Colors are assigned in order when omitted: <code>cyan</code>, <code>violet</code>, <code>emerald</code>, <code>amber</code>,
    <code>rose</code>. Set <code>:area="false"</code> to draw the lines only.
</p>

<x-docs.example name="charts.line" />

<h2 id="bar">Bar</h2>

<p>
    For a single series, <code>data</code> takes plain values or <code>label</code>/<code>value</code> pairs, and
    <code>legend</code> names it. Several series are drawn as grouped bars.
</p>

<x-docs.example name="charts.bar" />

<h2 id="donut">Donut</h2>

<p>
    Shows <code>value</code> as a share of <code>max</code>. The texts in the center are up to you, so format them as you need;
    <code>stats</code> or the slot add rows under the chart.
</p>

<x-docs.example name="charts.donut" />

<h2 id="props">Props</h2>

<x-docs.props :components="['chart.line', 'chart.bar', 'chart.donut']" />
