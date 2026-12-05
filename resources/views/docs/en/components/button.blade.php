<p>
    A native <code>&lt;button&gt;</code> with five variants and three sizes. Every extra attribute, including
    <code>wire:click</code>, <code>x-on:click</code> or <code>class</code>, is merged onto the button.
</p>

<h2 id="variants">Variants</h2>

<p>Use <code>accent</code> for the main action of a view and <code>destructive</code> for irreversible ones.</p>

<x-docs.example name="button.variants" />

<h2 id="sizes">Sizes</h2>

<x-docs.example name="button.sizes" />

<h2 id="icons">With icons</h2>

<p>
    Place an <a href="{{ route('docs.show', 'components/icon') }}" wire:navigate>icon</a> next to the label. Icon-only buttons
    need an <code>aria-label</code> so screen readers can announce them.
</p>

<x-docs.example name="button.icons" />

<h2 id="disabled">Disabled</h2>

<x-docs.example name="button.disabled" />

<h2 id="loading">Loading state</h2>

<p>
    With Livewire, add <code>spinner</code> to disable the button and show a loader while its <code>wire:click</code> runs.
    To watch another action or property, name it: <code>spinner="save"</code>. This is useful for submit buttons, whose action
    lives on the form's <code>wire:submit</code>.
</p>

<x-docs.example name="button.loading" :files="['resources/views/components/demos/⚡loading.blade.php']" />

<h2 id="props">Props</h2>

<x-docs.props components="button" />
