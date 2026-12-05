<p>
    A floating action button for the main action of a screen on a phone, such as "New expense". It floats in the bottom-right
    corner, above the <a href="{{ route('docs.show', 'components/navigation') }}#bottom-nav" wire:navigate>bottom navigation</a>.
</p>

<h2 id="usage">Usage</h2>

<p>
    <code>label</code> is required: the button only shows an icon, so the label becomes its <code>aria-label</code>. It handles
    clicks like any button.
</p>

<x-docs.example name="fab.basic" />

<x-docs.code>
    @verbatim
        <x-nozenv::fab label="New expense" wire:click="create" />
    @endverbatim
</x-docs.code>

<h2 id="modal">Opening a modal</h2>

<p>Wrap it in <code>modal.trigger</code>. A <code>responsive</code> panel suits it: a bottom sheet on phones, a slide-over on desktops.</p>

<x-docs.example name="fab.modal" />

<h2 id="position">Position</h2>

<ul>
    <li>
        It sits at <code>bottom-20</code> plus the safe area on phones, just above a <code>bottom-nav</code>, and at
        <code>bottom-6</code> from <code>lg</code> up, where the bar is hidden.
    </li>
    <li>
        <code>class</code> goes to the wrapper, so use it to move the button: <code>class="bottom-32"</code>. Every other attribute,
        such as <code>wire:click</code> or <code>x-on:click</code>, goes to the button.
    </li>
</ul>

<h2 id="props">Props</h2>

<x-docs.props :components="['fab']" />
