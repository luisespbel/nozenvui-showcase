<p>
    A menu that opens from a trigger. It closes on a click outside, on Escape and when an item is chosen.
</p>

<h2 id="usage">Usage</h2>

<p>
    The trigger can be any element. Items with <code>href</code> render a link; without it they render a button, so you can
    attach <code>wire:click</code> or <code>x-on:click</code>.
</p>

<x-docs.example name="dropdown.basic" />

<h2 id="placement">Placement</h2>

<p>
    <code>align="right"</code> lines the menu up with the right edge of the trigger, and <code>side="top"</code> opens it above.
    The menu is positioned with Alpine's anchor plugin using fixed positioning, so it is never clipped by a table or a card with
    <code>overflow: hidden</code>.
</p>

<x-docs.example name="dropdown.placement" />

<x-nozenv::alert class="docs-note" title="Alpine plugins">
    Livewire bundles the anchor plugin. Without Livewire, install <code>@alpinejs/anchor</code> as shown in
    <a href="{{ route('docs.show', 'getting-started/setup') }}" wire:navigate>Setup</a>.
</x-nozenv::alert>

<h2 id="props">Props</h2>

<x-docs.props :components="['dropdown', 'dropdown.trigger', 'dropdown.menu', 'dropdown.item', 'dropdown.separator']" />
