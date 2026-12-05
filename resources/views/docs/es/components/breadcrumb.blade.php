<p>
    Muestra en qué punto de la jerarquía de tu aplicación está la página actual. Los separadores se añaden solos entre elementos.
</p>

<h2 id="usage">Uso</h2>

<x-docs.example name="breadcrumb.basic" />

<ul>
    <li>Marca el último elemento como <code>active</code>: se muestra como texto con <code>aria-current="page"</code>.</li>
    <li>Los elementos sin <code>href</code> también se muestran como texto, útil para secciones que no tienen página propia.</li>
    <li>Añade <code>navigate</code> para usar <code>wire:navigate</code> en los enlaces.</li>
</ul>

<h2 id="props">Props</h2>

<x-docs.props :components="['breadcrumb', 'breadcrumb.item']" />
