<p>
    Un botón de acción flotante para la acción principal de una pantalla en el móvil, como "Nuevo gasto". Flota en la esquina
    inferior derecha, sobre la <a href="{{ route('docs.show', 'components/navigation') }}#bottom-nav" wire:navigate>navegación
    inferior</a>.
</p>

<h2 id="usage">Uso</h2>

<p>
    <code>label</code> es obligatoria: el botón solo muestra un icono, así que la etiqueta se convierte en su <code>aria-label</code>.
    Responde a los clics como cualquier botón.
</p>

<x-docs.example name="fab.basic" />

<x-docs.code>
    @verbatim
        <x-nozenv::fab label="New expense" wire:click="create" />
    @endverbatim
</x-docs.code>

<h2 id="modal">Abrir un modal</h2>

<p>
    Envuélvelo en <code>modal.trigger</code>. Le va bien un panel <code>responsive</code>: una hoja inferior en el móvil y un panel
    lateral en escritorio.
</p>

<x-docs.example name="fab.modal" />

<h2 id="position">Posición</h2>

<ul>
    <li>
        En el móvil se sitúa a <code>bottom-20</code> más el safe area, justo encima de un <code>bottom-nav</code>, y a
        <code>bottom-6</code> desde <code>lg</code>, donde la barra está oculta.
    </li>
    <li>
        <code>class</code> va al contenedor, así que úsala para moverlo: <code>class="bottom-32"</code>. El resto de atributos, como
        <code>wire:click</code> o <code>x-on:click</code>, van al botón.
    </li>
</ul>

<h2 id="props">Props</h2>

<x-docs.props :components="['fab']" />
