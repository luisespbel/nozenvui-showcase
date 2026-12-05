<p>
    Renderiza un icono SVG de <a href="https://lucide.dev/icons" target="_blank" rel="noopener">Lucide</a> a través de Blade Icons.
    Todos los demás componentes lo usan, así que si cambias aquí el set de iconos, cambia en todas partes.
</p>

<h2 id="usage">Uso</h2>

<p>Los iconos heredan el color del texto, así que dales color con clases <code>text-*</code>.</p>

<x-docs.example name="icon.basic" />

<h2 id="icon-set">Usar otro set de iconos</h2>

<p>
    El componente renderiza <code>&lt;x-{prefix}-{name}&gt;</code>. Instala otro set de Blade Icons y cambia
    <code>icons.prefix</code> en la <a href="{{ route('docs.show', 'guides/configuration') }}" wire:navigate>configuración</a>,
    por ejemplo a <code>heroicon-o</code>. Comprueba que el nuevo set tenga los iconos que usan los componentes internamente
    (<code>x</code>, <code>check</code>, <code>chevron-right</code>, …).
</p>

<h2 id="props">Props</h2>

<x-docs.props components="icon" />
