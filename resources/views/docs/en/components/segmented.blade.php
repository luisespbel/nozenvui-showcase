<p>
    Switches between a few views or types, such as expenses and income. It is a group of native radios styled as buttons, so arrow
    keys move the selection and there is no active state to manage.
</p>

<h2 id="livewire">With Livewire</h2>

<p>
    <code>wire:model</code> and <code>x-model</code> go to the radios; any other attribute goes to the group. Use
    <code>.live</code> to refresh on every change, and <code>#[Url]</code> to keep the selection in the address bar.
</p>

<x-docs.example name="segmented.livewire" :files="['resources/views/components/demos/⚡segmented.blade.php']" />

<p>
    Pass <code>value</code> too when you bind it, so the server renders the selection before Livewire hydrates the page.
    <code>label</code> is the accessible name of the group.
</p>

<h2 id="overflow">Many options</h2>

<p>With more options than fit, it scrolls horizontally inside its own width instead of overflowing the page, even at 320&nbsp;px.</p>

<x-docs.example name="segmented.scroll" />

<h2 id="props">Props</h2>

<x-docs.props components="segmented" />
