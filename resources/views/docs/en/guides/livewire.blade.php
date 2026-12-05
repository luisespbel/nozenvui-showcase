<p>
    Every component works in plain Blade, and Livewire 3 and 4 are supported out of the box: <code>wire:*</code> attributes are
    inert without Livewire, so you never need two versions of a view.
</p>

<h2 id="forms">Forms and validation errors</h2>

<p>
    <code>wire:model</code>, with any modifier, is forwarded to the native control. Validation errors are rendered
    automatically under each control: the field name comes from <code>wire:model</code> (or <code>name</code>), and the control
    gets <code>aria-invalid</code> and a destructive border. Submit the form empty to see it.
</p>

<x-docs.example name="livewire.form-validation" :files="['resources/views/components/demos/⚡form-validation.blade.php']" />

<ul>
    <li>The combobox binds through <code>x-modelable</code>, so <code>wire:model.live</code> syncs both ways: pick a country, or set it from PHP.</li>
    <li>Radios only flag the invalid state; render the group message once with <code>&lt;x-nozenv::error for="plan" /&gt;</code>.</li>
    <li>Pass <code>error="…"</code> to show your own message, or <code>:show-error="false"</code> to keep only the red border.</li>
</ul>

<h2 id="modals">Modals</h2>

<p>
    Bind a modal to a boolean property with <code>wire:model</code>, or give it a <code>name</code> and open it from anywhere by
    dispatching an event. Focus moves into the modal (to the <code>autofocus</code> field in the invite example) and returns when it closes.
</p>

<x-docs.example name="livewire.modals" :files="['resources/views/components/demos/⚡modals.blade.php']" />

<x-docs.code lang="php">
    $this->dispatch('nozenvui-modal-open', name: 'invite');
    $this->dispatch('nozenvui-modal-close', name: 'invite');
</x-docs.code>

<h2 id="toasts">Toasts</h2>

<p>
    Add the <code>InteractsWithToasts</code> trait to a component and call <code>$this-&gt;toast()</code>. Before a redirect,
    including <code>redirect(navigate: true)</code>, use <code>Toast::flash()</code> so the toast is shown on the next page.
</p>

<x-docs.example name="livewire.toasts" :files="['resources/views/components/demos/⚡toasts.blade.php']" />

<p>
    Toasts need <code>&lt;x-nozenv::toaster /&gt;</code> once in your layout. See the <a href="{{ route('docs.show', 'components/toaster') }}" wire:navigate>Toaster</a>
    page for the JavaScript API.
</p>

<h2 id="loading">Loading states</h2>

<p>
    <code>spinner</code> on a button disables it and shows a loader while its action runs. Details on the
    <a href="{{ route('docs.show', 'components/button') }}" wire:navigate>Button</a> page.
</p>

<x-docs.example name="livewire.loading" :files="['resources/views/components/demos/⚡loading.blade.php']" />

<h2 id="navigate">SPA navigation</h2>

<p>
    Add <code>navigate</code> to <code>nav.link</code>, <code>nav.brand</code>, <code>sidebar.link</code>, <code>dropdown.item</code> or
    <code>breadcrumb.item</code> to render <code>wire:navigate</code>. This wiki uses it in the sidebar: pages change without a full reload,
    and the theme is re-applied after every navigation.
</p>

<x-docs.code>
    @verbatim
        <x-nozenv::sidebar.link href="/settings" icon="settings" navigate>Settings</x-nozenv::sidebar.link>
    @endverbatim
</x-docs.code>

<h2 id="assets">Pages without Livewire components</h2>

<x-nozenv::alert variant="warning" class="docs-note" title="Alpine is part of Livewire's assets">
    Livewire only injects its assets, and Alpine with them, on pages that render a Livewire component. If your layout also serves
    plain Blade pages, add <code>@@livewireStyles</code> and <code>@@livewireScripts</code> so interactive components work everywhere.
</x-nozenv::alert>

<x-docs.code>
    @verbatim
        <x-nozenv::layout.app>
            <x-slot:head>
                @vite(['resources/css/app.css', 'resources/js/app.js'])
                @livewireStyles
            </x-slot:head>

            {{ $slot }}

            <x-slot:scripts>
                <x-nozenv::toaster />
                @livewireScripts
            </x-slot:scripts>
        </x-nozenv::layout.app>
    @endverbatim
</x-docs.code>
