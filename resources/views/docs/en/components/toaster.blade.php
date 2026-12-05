<p>
    Short messages that appear in the bottom-right corner and disappear on their own. Place
    <code>&lt;x-nozenv::toaster /&gt;</code> once in your layout, then trigger toasts from PHP or JavaScript.
</p>

<h2 id="types">Types</h2>

<p>
    Every toast has a <code>message</code> and, optionally, a <code>type</code> (<code>info</code>, <code>success</code>,
    <code>warning</code> or <code>error</code>), a <code>title</code> and a <code>duration</code> in milliseconds.
</p>

<x-docs.example name="toaster.types" />

<h2 id="javascript">From JavaScript</h2>

<p>The toaster listens for a <code>toast</code> event on <code>window</code>:</p>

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

<h2 id="livewire">From Livewire and controllers</h2>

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
    Flashed toasts are shown on the next page, including after <code>redirect(navigate: true)</code>. Try both in the
    <a href="{{ route('docs.show', 'guides/livewire') }}#toasts" wire:navigate>Livewire guide</a>.
</p>

<p>
    The event name, the session key and the default duration can be changed in the
    <a href="{{ route('docs.show', 'guides/configuration') }}" wire:navigate>configuration</a>.
</p>
