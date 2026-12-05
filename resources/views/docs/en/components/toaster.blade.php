<p>
    Short messages that appear in a corner of the screen, bottom-right by default, and disappear on their own. Place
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

<h2 id="position">Position</h2>

<p>
    <code>position</code> places the toasts in one of six spots. Toasts slide in from the edge they sit on and keep clear of the
    safe area of notched phones. On narrow screens they are never wider than the screen minus 2&nbsp;rem.
</p>

<x-docs.example name="toaster.positions" />

<x-docs.code>
    @verbatim
        <x-nozenv::toaster position="top-center" />
    @endverbatim
</x-docs.code>

<ul>
    <li>
        Set it for the whole app with the <code>toast.position</code> config, or per layout with the prop, which wins.
    </li>
    <li>
        With <code>right</code> or <code>responsive</code> <a href="{{ route('docs.show', 'components/modal') }}#sides" wire:navigate>modal panels</a>,
        <code>bottom-right</code> covers the footer buttons and <code>top-right</code> the close button. <code>top-center</code>
        avoids both at most widths.
    </li>
</ul>

<p>
    The event name, the session key, the default duration and the position can be changed in the
    <a href="{{ route('docs.show', 'guides/configuration') }}#toast" wire:navigate>configuration</a>.
</p>

<h2 id="props">Props</h2>

<x-docs.props components="toaster" />
