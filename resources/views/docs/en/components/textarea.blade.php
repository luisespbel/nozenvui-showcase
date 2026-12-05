<p>
    A multi-line text field with the same validation support as the
    <a href="{{ route('docs.show', 'components/input') }}" wire:navigate>input</a>. Every attribute you pass goes to the
    <code>&lt;textarea&gt;</code>, and the default slot is its initial value.
</p>

<h2 id="usage">Usage</h2>

<p><code>rows</code> sets how many lines are visible: three by default.</p>

<x-docs.example name="textarea.basic" />

<h2 id="errors">Validation errors</h2>

<p>
    The message is read from the error bag using the field name from <code>wire:model</code> or <code>name</code>. Pass
    <code>error</code> to show a message yourself, or <code>:show-error="false"</code> to keep only the red border.
</p>

<x-docs.example name="textarea.error" />

<h2 id="props">Props</h2>

<x-docs.props components="textarea" />
