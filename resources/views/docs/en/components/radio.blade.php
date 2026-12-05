<p>
    A native radio button with its label. Give every radio of a group the same <code>name</code> or <code>wire:model</code>.
</p>

<h2 id="usage">Usage</h2>

<x-docs.example name="radio.basic" />

<h2 id="errors">Validation errors</h2>

<p>
    A group has one message but several radios, so radios only show the invalid style. Render the message once, after the group,
    with <code>&lt;x-nozenv::error for="plan" /&gt;</code>. With <code>wire:model</code> or <code>name</code>, both read the error
    bag; this example passes the messages directly.
</p>

<x-docs.example name="radio.error" />

<h2 id="props">Props</h2>

<x-docs.props components="radio" />
