<p>
    A text input that filters a list of options as you type. Pick with the mouse, or press Enter when a single option is left.
    The button at the end opens the list or clears the selection.
</p>

<h2 id="usage">Usage</h2>

<p>
    <code>options</code> takes strings, or arrays with a <code>value</code> and a <code>label</code> when they differ (for example, ids).
    <code>value</code> sets the initial selection.
</p>

<x-docs.example name="combobox.basic" />

<h2 id="binding">Binding the value</h2>

<p>
    The combobox has no native input to bind to, so it exposes its selection through <code>x-modelable</code>. That means
    <code>wire:model</code> and <code>x-model</code> both work, in both directions:
</p>

<x-docs.code>
    @verbatim
        <x-nozenv::combobox wire:model.live="country" :options="$countries" />

        <div x-data="{ country: 'Chile' }">
            <x-nozenv::combobox x-model="country" :options="['Chile', 'Mexico']" />
        </div>
    @endverbatim
</x-docs.code>

<p>
    For a classic form submission, pass <code>name</code> and a hidden input with that name holds the value. The
    <a href="{{ route('docs.show', 'guides/livewire') }}#forms" wire:navigate>Livewire form example</a> also sets the value from the server.
</p>

<h2 id="errors">Validation errors</h2>

<x-docs.example name="combobox.error" />

<h2 id="translations">Translations</h2>

<p>
    The default placeholder ("Search...") and the empty state ("No results for") are translated. See
    <a href="{{ route('docs.show', 'guides/localization') }}" wire:navigate>Localization</a>.
</p>

<h2 id="props">Props</h2>

<x-docs.props components="combobox" />
