<p>
    Un mensaje dentro de la página: un aviso sobre un formulario, el resultado de una acción o una advertencia sobre la vista actual.
    Para mensajes breves que desaparecen solos, usa <a href="{{ route('docs.show', 'components/toaster') }}" wire:navigate>toasts</a>.
</p>

<h2 id="variants">Variantes</h2>

<p>Cada variante define el color y un icono por defecto.</p>

<x-docs.example name="alert.variants" />

<h2 id="title-and-dismiss">Título, icono y cierre</h2>

<p>
    <code>title</code> añade una primera línea en negrita, <code>icon</code> sustituye el icono de la variante por cualquier icono
    de Lucide y <code>dismissible</code> añade un botón que oculta la alerta en el navegador. El botón tiene un
    <code>aria-label</code> traducido.
</p>

<x-docs.example name="alert.title" />

<h2 id="props">Props</h2>

<x-docs.props components="alert" />
