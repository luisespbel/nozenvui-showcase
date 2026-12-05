<p>
    Un menú que se abre desde un disparador. Se cierra al hacer clic fuera, al pulsar Escape y al elegir una opción.
</p>

<h2 id="usage">Uso</h2>

<p>
    El disparador puede ser cualquier elemento. Los elementos con <code>href</code> son enlaces; sin él son botones, así que puedes
    añadirles <code>wire:click</code> o <code>x-on:click</code>.
</p>

<x-docs.example name="dropdown.basic" />

<h2 id="placement">Posición</h2>

<p>
    <code>align="right"</code> alinea el menú con el borde derecho del disparador y <code>side="top"</code> lo abre hacia arriba.
    El menú se posiciona con el plugin anchor de Alpine usando posición fija, así que nunca lo recorta una tabla o una tarjeta con
    <code>overflow: hidden</code>.
</p>

<x-docs.example name="dropdown.placement" />

<x-nozenv::alert class="docs-note" title="Plugins de Alpine">
    Livewire incluye el plugin anchor. Sin Livewire, instala <code>@alpinejs/anchor</code> como se explica en
    <a href="{{ route('docs.show', 'getting-started/setup') }}" wire:navigate>Configuración inicial</a>.
</x-nozenv::alert>

<h2 id="props">Props</h2>

<x-docs.props :components="['dropdown', 'dropdown.trigger', 'dropdown.menu', 'dropdown.item', 'dropdown.separator']" />
