<p>
    Un <code>&lt;button&gt;</code> nativo con cinco variantes y tres tamaños. Cualquier atributo extra, incluidos
    <code>wire:click</code>, <code>x-on:click</code> o <code>class</code>, se aplica al botón.
</p>

<h2 id="variants">Variantes</h2>

<p>Usa <code>accent</code> para la acción principal de una vista y <code>destructive</code> para las irreversibles.</p>

<x-docs.example name="button.variants" />

<h2 id="sizes">Tamaños</h2>

<x-docs.example name="button.sizes" />

<h2 id="icons">Con iconos</h2>

<p>
    Coloca un <a href="{{ route('docs.show', 'components/icon') }}" wire:navigate>icono</a> junto al texto. Los botones que
    solo tienen icono necesitan un <code>aria-label</code> para que los lectores de pantalla puedan anunciarlos.
</p>

<x-docs.example name="button.icons" />

<h2 id="disabled">Desactivado</h2>

<x-docs.example name="button.disabled" />

<h2 id="loading">Estado de carga</h2>

<p>
    Con Livewire, añade <code>spinner</code> para desactivar el botón y mostrar un indicador de carga mientras se ejecuta su
    <code>wire:click</code>. Para vigilar otra acción o propiedad, indica su nombre: <code>spinner="save"</code>. Es útil en botones
    de envío, cuya acción está en el <code>wire:submit</code> del formulario.
</p>

<x-docs.example name="button.loading" :files="['resources/views/components/demos/⚡loading.blade.php']" />

<h2 id="props">Props</h2>

<x-docs.props components="button" />
