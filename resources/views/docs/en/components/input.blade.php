<p>
    A text input. Every attribute you pass, such as <code>name</code>, <code>placeholder</code>, <code>required</code> or
    <code>wire:model.blur</code>, goes to the <code>&lt;input&gt;</code>.
</p>

<h2 id="usage">Usage</h2>

<x-docs.example name="input.basic" />

<h2 id="affixes">Prefix and suffix</h2>

<p>Short texts inside the input, such as a currency or a unit. The padding is adjusted for you.</p>

<x-docs.example name="input.affixes" />

<h2 id="errors">Validation errors</h2>

<p>
    The message is read from the error bag using the field name from <code>wire:model</code> or <code>name</code>, including
    nested names such as <code>items.0.name</code>. The input gets <code>aria-invalid</code> and a red border. Pass
    <code>error</code> to show a message yourself, or <code>:show-error="false"</code> to keep only the border.
</p>

<x-docs.example name="input.error" />

<p>
    Pair it with a <a href="{{ route('docs.show', 'components/label') }}" wire:navigate>label</a> through matching
    <code>for</code> and <code>id</code> attributes.
</p>

<h2 id="props">Props</h2>

<x-docs.props components="input" />
