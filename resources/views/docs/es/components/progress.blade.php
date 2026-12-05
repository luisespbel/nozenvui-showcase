<p>Una barra que muestra cuánto ha avanzado un valor hacia un máximo, con el rol <code>progressbar</code>.</p>

<h2 id="variants">Variantes</h2>

<x-docs.example name="progress.variants" />

<p>
    Necesita un nombre accesible: pasa <code>label</code>, o <code>aria-labelledby</code> apuntando a un encabezado visible.
    <code>class</code> y el resto de atributos van a la barra.
</p>

<h2 id="budget">Unidades reales y umbrales</h2>

<p>
    <code>value</code> y <code>max</code> pueden estar en la unidad de tus datos, como centavos. El componente no elige el color según
    el avance: los umbrales los decide tu app. Aquí, un presupuesto se pone amarillo al 80&nbsp;% y rojo al 100&nbsp;%.
</p>

<x-docs.example name="progress.budget" />

<ul>
    <li>
        Un <code>value</code> mayor que <code>max</code>, como <em>Travel</em>, llena la barra sin desbordarla, y
        <code>aria-valuenow</code> nunca pasa de <code>max</code>. Muestra la cifra real al lado, como hace el badge.
    </li>
    <li>Con <code>max</code> en <code>0</code> o menos, la barra se queda vacía en lugar de dividir entre cero.</li>
</ul>

<h2 id="props">Props</h2>

<x-docs.props components="progress" />
