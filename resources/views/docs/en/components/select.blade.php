<p>
    A native <code>&lt;select&gt;</code>. Write the options in the slot as usual, including <code>&lt;optgroup&gt;</code>.
    For long lists that need filtering, use the <a href="{{ route('docs.show', 'components/combobox') }}" wire:navigate>combobox</a>.
</p>

<h2 id="usage">Usage</h2>

<p><code>placeholder</code> adds a disabled first option that is selected until the user picks a value.</p>

<x-docs.example name="select.basic" />

<h2 id="errors">Validation errors</h2>

<p>
    Like <a href="{{ route('docs.show', 'components/input') }}#errors" wire:navigate>input</a>: the message is read from the error
    bag using <code>wire:model</code> or <code>name</code>, or passed with <code>error</code>.
</p>

<x-docs.example name="select.error" />

<h2 id="props">Props</h2>

<x-docs.props components="select" />
