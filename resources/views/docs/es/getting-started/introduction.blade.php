<p>
    nozenvui es un conjunto de componentes Blade para Laravel con estética de terminal: tipografía monoespaciada, bordes rectos y
    colores sobrios, en tema claro y oscuro. Son Blade y Alpine.js, con estilos de Tailwind CSS v4, y funcionan con o sin Livewire.
</p>

<x-docs.example name="introduction.preview" />

<h2 id="features">Características</h2>

<ul>
    <li><strong>{{ count(app(\Nozenvui\Support\ComponentCatalog::class)->names()) }} componentes</strong>: botones, formularios, modales, menús, tablas, gráficas, navegación y layouts.</li>
    <li><strong>Tema claro y oscuro</strong> basados en tokens de diseño CSS que puedes sobrescribir, intercambiables en tiempo real sin parpadeos.</li>
    <li><strong>Livewire 3 y 4</strong>: <code>wire:model</code> en todos los controles, errores de validación que se muestran solos, modales y toasts controlados desde PHP, estados de carga y <code>wire:navigate</code>.</li>
    <li><strong>Distribución híbrida</strong>: usa los componentes directamente desde <code>vendor/</code> y recibe actualizaciones con Composer, o copia a tu aplicación solo los que quieras cambiar.</li>
    <li><strong>Traducidos</strong> al inglés y al español, y accesibles: etiquetas, atributos <code>aria-*</code> y gestión del foco incluidos.</li>
</ul>

<h2 id="syntax">Sintaxis</h2>

<p>
    Todos los componentes viven bajo el prefijo <code>nozenv</code>. También se registra el alias corto <code>nz</code>, y puedes
    añadir los tuyos en la <a href="{{ route('docs.show', 'guides/configuration') }}" wire:navigate>configuración</a>.
</p>

<x-docs.code>
    @verbatim
        <x-nozenv::button variant="accent">Save</x-nozenv::button>
        <x-nz::button variant="accent">Save</x-nz::button>
    @endverbatim
</x-docs.code>

<p>
    Los atributos que no son props, como <code>class</code>, <code>id</code>, <code>wire:click</code> o <code>x-on:click</code>, se
    aplican al elemento principal del componente.
</p>

<h2 id="this-wiki">Sobre esta wiki</h2>

<p>
    Todos los ejemplos de estas páginas son reales: la pestaña <strong>Vista previa</strong> renderiza el componente y la pestaña
    <strong>Código</strong> muestra el archivo exacto que lo genera. Las tablas de props se leen del código de los componentes, así que
    siempre coinciden con la versión instalada. Los ejemplos están en inglés para que el código sea el mismo en ambos idiomas. Usa
    <kbd>Ctrl K</kbd> (<kbd>⌘ K</kbd> en macOS) para buscar.
</p>

<p>
    Empieza por la <a href="{{ route('docs.show', 'getting-started/installation') }}" wire:navigate>Instalación</a>.
</p>
