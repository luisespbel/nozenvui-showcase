<p>
    nozenvui is a set of Blade components for Laravel with a terminal look: monospace type, sharp edges and quiet colors, in
    light and dark themes. They are plain Blade and Alpine.js, styled with Tailwind CSS v4, and they work with or without Livewire.
</p>

<x-docs.example name="introduction.preview" />

<h2 id="features">Features</h2>

<ul>
    <li><strong>{{ count(app(\Nozenvui\Support\ComponentCatalog::class)->names()) }} components</strong>: buttons, forms, modals, dropdowns, tables, charts, navigation and layouts.</li>
    <li><strong>Light and dark themes</strong> built on CSS design tokens you can override, switchable at runtime without a flash.</li>
    <li><strong>Livewire 3 and 4</strong>: <code>wire:model</code> on every control, validation errors rendered for you, modals and toasts controlled from PHP, loading states and <code>wire:navigate</code>.</li>
    <li><strong>Hybrid distribution</strong>: use the components straight from <code>vendor/</code> and get updates with Composer, or copy only the ones you want to change into your app.</li>
    <li><strong>Translated</strong> into English and Spanish, and accessible: labels, <code>aria-*</code> attributes and focus management are built in.</li>
</ul>

<h2 id="syntax">Syntax</h2>

<p>
    Every component lives under the <code>nozenv</code> prefix. The shorter <code>nz</code> alias is registered too, and you can
    add your own in the <a href="{{ route('docs.show', 'guides/configuration') }}" wire:navigate>configuration</a>.
</p>

<x-docs.code>
    @verbatim
        <x-nozenv::button variant="accent">Save</x-nozenv::button>
        <x-nz::button variant="accent">Save</x-nz::button>
    @endverbatim
</x-docs.code>

<p>
    Attributes you don't declare as props, such as <code>class</code>, <code>id</code>, <code>wire:click</code> or
    <code>x-on:click</code>, are merged onto the component's main element.
</p>

<h2 id="this-wiki">About this wiki</h2>

<p>
    Every example on these pages is live: the <strong>Preview</strong> tab renders the real component and the <strong>Code</strong>
    tab shows the exact file that produced it. The props tables are read from the component sources, so they always match the
    installed version. Use <kbd>Ctrl K</kbd> (<kbd>⌘ K</kbd> on macOS) to search.
</p>

<p>
    Start with <a href="{{ route('docs.show', 'getting-started/installation') }}" wire:navigate>Installation</a>.
</p>
