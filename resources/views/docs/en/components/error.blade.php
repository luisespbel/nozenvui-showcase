<p>
    A validation message in the destructive color. <code>input</code>, <code>select</code>, <code>checkbox</code> and
    <code>combobox</code> already render it for you, so you only need it on its own for groups of radios, custom controls or
    a message that lives somewhere else.
</p>

<h2 id="usage">Usage</h2>

<p>
    <code>for</code> reads the first message for a field from the error bag, which works with Livewire and with classic form
    submissions. <code>message</code> shows a text of your own. Nothing is rendered when there is no message.
</p>

<x-docs.code>
    @verbatim
        <x-nozenv::error for="plan" />
        <x-nozenv::error for="items.0.name" />
    @endverbatim
</x-docs.code>

<x-docs.example name="error.basic" />

<h2 id="props">Props</h2>

<x-docs.props components="error" />
