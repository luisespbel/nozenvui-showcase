<p>
    Mensajes breves que aparecen en una esquina de la pantalla, la inferior derecha por defecto, y desaparecen solos. Coloca <code>&lt;x-nozenv::toaster /&gt;</code>
    una vez en tu layout y lanza toasts desde PHP o JavaScript.
</p>

<h2 id="types">Tipos</h2>

<p>
    Cada toast tiene un <code>message</code> y, opcionalmente, un <code>type</code> (<code>info</code>, <code>success</code>,
    <code>warning</code> o <code>error</code>), un <code>title</code> y una duración en milisegundos (<code>duration</code>).
</p>

<x-docs.example name="toaster.types" />

<h2 id="javascript">Desde JavaScript</h2>

<p>El toaster escucha el evento <code>toast</code> en <code>window</code>:</p>

<x-docs.code>
    @verbatim
        <button x-on:click="$dispatch('toast', { type: 'success', message: 'Saved' })">Save</button>
    @endverbatim
</x-docs.code>

<x-docs.code lang="js">
    window.dispatchEvent(new CustomEvent('toast', {
        detail: { type: 'error', title: 'Upload failed', message: 'The file is too large.', duration: 6000 },
    }));
</x-docs.code>

<h2 id="livewire">Desde Livewire y controladores</h2>

<x-docs.code lang="php">
    use Nozenvui\Concerns\InteractsWithToasts;
    use Nozenvui\Toast;

    // In a Livewire component that uses InteractsWithToasts
    $this->toast('Profile saved', 'success', title: 'Saved');

    // Before a redirect, or from a controller
    Toast::flash('Profile saved', 'success');

    return redirect()->route('dashboard');
</x-docs.code>

<p>
    Los toasts guardados con flash se muestran en la página siguiente, también después de <code>redirect(navigate: true)</code>.
    Prueba ambos en la <a href="{{ route('docs.show', 'guides/livewire') }}#toasts" wire:navigate>guía de Livewire</a>.
</p>

<h2 id="position">Posición</h2>

<p>
    <code>position</code> coloca los toasts en uno de seis lugares. Los toasts entran desde el borde en el que están y respetan el
    safe area de los móviles con notch. En pantallas estrechas nunca miden más que la pantalla menos 2&nbsp;rem.
</p>

<x-docs.example name="toaster.positions" />

<x-docs.code>
    @verbatim
        <x-nozenv::toaster position="top-center" />
    @endverbatim
</x-docs.code>

<ul>
    <li>
        Fíjala para toda la app con la config <code>toast.position</code>, o por layout con la prop, que tiene prioridad.
    </li>
    <li>
        Con <a href="{{ route('docs.show', 'components/modal') }}#sides" wire:navigate>paneles de modal</a> <code>right</code> o
        <code>responsive</code>, <code>bottom-right</code> queda encima de los botones del pie y <code>top-right</code> sobre el botón
        de cerrar. <code>top-center</code> evita ambos en la mayoría de los anchos.
    </li>
</ul>

<p>
    El nombre del evento, la clave de sesión, la duración por defecto y la posición se pueden cambiar en la
    <a href="{{ route('docs.show', 'guides/configuration') }}#toast" wire:navigate>configuración</a>.
</p>

<h2 id="props">Props</h2>

<x-docs.props components="toaster" />
