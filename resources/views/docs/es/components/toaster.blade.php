<p>
    Mensajes breves que aparecen en la esquina inferior derecha y desaparecen solos. Coloca <code>&lt;x-nozenv::toaster /&gt;</code>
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

<p>
    El nombre del evento, la clave de sesión y la duración por defecto se pueden cambiar en la
    <a href="{{ route('docs.show', 'guides/configuration') }}" wire:navigate>configuración</a>.
</p>
