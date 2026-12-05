<p>
    A text input that filters a list of options as you type, for long lists such as countries, users or categories. The button at
    the end opens the list or clears the selection.
</p>

<h2 id="usage">Usage</h2>

<p>
    <code>value</code> sets the selection. Opening a combobox that has a value shows the whole list: it filters only while you type,
    and ignores accents.
</p>

<x-docs.example name="combobox.basic" />

<p>
    It opens on a click, an arrow key or typing, not on focus, so tabbing through a form does not unfold every list. Then the arrow
    keys move through the options, <kbd>Enter</kbd> picks one, and <kbd>Tab</kbd> or <kbd>Escape</kbd> close the list. Inside a
    <a href="{{ route('docs.show', 'components/modal') }}" wire:navigate>modal</a>, <kbd>Escape</kbd> closes only the list. Text
    that picks nothing goes back to the selection.
</p>

<h2 id="options">Options</h2>

<p>
    <code>options</code> takes a list of strings, <code>value =&gt; label</code> pairs such as
    <code>$users-&gt;pluck('name', 'id')</code>, or arrays with a <code>value</code> and a <code>label</code>.
</p>

<x-docs.example name="combobox.options" />

<p>
    The value is compared as text, so <code>5</code> and <code>'5'</code> are the same option, whether it comes from the database or
    from a request.
</p>

<h3 id="groups">Groups</h3>

<p>
    Add a <code>group</code> key to the array options to show a heading above consecutive options of the same group. Type
    <code>nomina</code>: it finds <em>Nómina</em>.
</p>

<x-docs.example name="combobox.groups" />

<h2 id="states">Required and disabled</h2>

<p>On a required field, <code>:clearable="false"</code> removes the clear button. <code>:disabled="true"</code> disables the input.</p>

<x-docs.example name="combobox.states" />

<h2 id="binding">Binding the value</h2>

<p>
    The combobox has no native input to bind to, so it exposes its selection through <code>x-modelable</code>. That means
    <code>wire:model</code> and <code>x-model</code> both work, in both directions. Pass <code>value</code> too, so the server
    renders the selection before the page hydrates.
</p>

<x-docs.code>
    @verbatim
        <x-nozenv::combobox wire:model.live="country" :value="$country" :options="$countries" />

        {{-- A string property cannot hold null: send an empty string when cleared --}}
        <x-nozenv::combobox wire:model="category" :value="$category" :options="$categories" empty-value="" />

        <div x-data="{ country: 'Chile' }">
            <x-nozenv::combobox x-model="country" :options="['Chile', 'Mexico']" />
        </div>
    @endverbatim
</x-docs.code>

<ul>
    <li>Clearing sends <code>empty-value</code>, <code>null</code> by default.</li>
    <li>
        The list is replaced by itself when the options change after a Livewire update, through a computed <code>wire:key</code>.
        If you pass your own <code>wire:key</code>, change it when the options change.
    </li>
    <li>
        For a classic form submission, pass <code>name</code> and a hidden input with that name holds the value. An
        <code>id</code> goes to the input, so <code>&lt;x-nozenv::label for="…"&gt;</code> works.
    </li>
</ul>

<p>
    The <a href="{{ route('docs.show', 'guides/livewire') }}#forms" wire:navigate>Livewire form example</a> also sets the value from
    the server.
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
