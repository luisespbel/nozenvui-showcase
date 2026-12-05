<p>
    A native checkbox with its label. Every attribute, including <code>name</code>, <code>value</code>,
    <code>disabled</code> and <code>wire:model</code>, goes to the <code>&lt;input&gt;</code>.
</p>

<h2 id="usage">Usage</h2>

<p>Use <code>label</code> for plain text or the slot for rich content such as links.</p>

<x-docs.example name="checkbox.basic" />

<h2 id="errors">Validation errors</h2>

<p>
    The error for the field is read from the error bag using <code>wire:model</code> or <code>name</code>, and shown under the
    checkbox. Pass <code>error</code> to show your own message, as here, or <code>:show-error="false"</code> to keep only the red
    border.
</p>

<x-docs.example name="checkbox.error" />

<p>
    With Livewire, bind it to a boolean property: <code>&lt;x-nozenv::checkbox wire:model="terms" label="…" /&gt;</code>. See the
    <a href="{{ route('docs.show', 'guides/livewire') }}#forms" wire:navigate>form example</a>.
</p>

<h2 id="props">Props</h2>

<x-docs.props components="checkbox" />
