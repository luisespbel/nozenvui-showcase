<p>
    A dropdown that shows its options as a grid: icons, colors or anything small. <code>icon-picker</code> and
    <code>color-picker</code> cover the two common cases; <code>picker</code> and <code>picker.option</code> build any other.
</p>

<h2 id="livewire">Icons and colors</h2>

<p>The color picked in the first one tints the grid of the second, through <code>wire:model.live</code>:</p>

<x-docs.example name="picker.livewire" :files="['resources/views/components/demos/⚡picker.blade.php']" />

<ul>
    <li>
        It binds through <code>x-modelable</code>, like the <a href="{{ route('docs.show', 'components/combobox') }}" wire:navigate>combobox</a>,
        so <code>wire:model</code> and <code>x-model</code> work. Pass <code>value</code> too, so the server renders the selection.
        Without a binding, <code>name</code> adds a hidden input for classic forms.
    </li>
    <li>
        Store colors as token names. A <code>color-picker</code> value that is not a token is painted with a neutral swatch. See
        <a href="{{ route('docs.show', 'components/icon-tile') }}" wire:navigate>icon tile</a> for the colors.
    </li>
    <li>An <code>id</code> goes to the trigger, so <code>&lt;x-nozenv::label for="…"&gt;</code> works.</li>
</ul>

<h2 id="custom">Custom picker</h2>

<p>
    Each <code>picker.option</code> takes a <code>value</code> and a <code>label</code>, which is its accessible name and tooltip.
    The <code>preview</code> slot is what the closed trigger shows: give each option an element with
    <code>x-show="selected == 'value'"</code> and <code>x-cloak</code>. <code>columns</code> sets the width of the grid.
</p>

<x-docs.example name="picker.custom" />

<h2 id="modal">Inside a modal</h2>

<x-docs.example name="picker.modal" />

<p>
    Arrow keys, <kbd>Home</kbd> and <kbd>End</kbd> move the focus through the grid. <kbd>Tab</kbd> closes it and moves on to the next
    field. <kbd>Escape</kbd> closes only the picker, not the modal around it.
</p>

<h2 id="props">Props</h2>

<x-docs.props :components="['picker', 'picker.option', 'icon-picker', 'color-picker']" />
