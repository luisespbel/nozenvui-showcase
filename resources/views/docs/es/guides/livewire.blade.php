<p>
    Todos los componentes funcionan en Blade puro, y Livewire 3 y 4 están soportados sin configuración: los atributos <code>wire:*</code>
    no hacen nada sin Livewire, así que nunca necesitas dos versiones de una vista.
</p>

<h2 id="forms">Formularios y errores de validación</h2>

<p>
    <code>wire:model</code>, con cualquier modificador, llega al control nativo. Los errores de validación se muestran solos bajo
    cada control: el nombre del campo sale de <code>wire:model</code> (o de <code>name</code>), y el control recibe
    <code>aria-invalid</code> y un borde en rojo. Envía el formulario vacío para verlo.
</p>

<x-docs.example name="livewire.form-validation" :files="['resources/views/components/demos/⚡form-validation.blade.php']" />

<ul>
    <li>El combobox se enlaza con <code>x-modelable</code>, así que <code>wire:model.live</code> sincroniza en ambos sentidos: elige un país o asígnalo desde PHP.</li>
    <li>Los radios solo marcan el estado inválido; muestra el mensaje del grupo una vez con <code>&lt;x-nozenv::error for="plan" /&gt;</code>.</li>
    <li>Pasa <code>error="…"</code> para mostrar tu propio mensaje, o <code>:show-error="false"</code> para dejar solo el borde rojo.</li>
</ul>

<h2 id="modals">Modales</h2>

<p>
    Enlaza un modal a una propiedad booleana con <code>wire:model</code>, o dale un <code>name</code> y ábrelo desde cualquier sitio
    lanzando un evento. El foco entra al modal (al campo con <code>autofocus</code> en el ejemplo de invitación) y vuelve al cerrarlo.
</p>

<x-docs.example name="livewire.modals" :files="['resources/views/components/demos/⚡modals.blade.php']" />

<x-docs.code lang="php">
    $this->dispatch('nozenvui-modal-open', name: 'invite');
    $this->dispatch('nozenvui-modal-close', name: 'invite');
</x-docs.code>

<h2 id="toasts">Toasts</h2>

<p>
    Añade el trait <code>InteractsWithToasts</code> a un componente y llama a <code>$this-&gt;toast()</code>. Antes de un redirect,
    incluido <code>redirect(navigate: true)</code>, usa <code>Toast::flash()</code> para que el toast aparezca en la página siguiente.
</p>

<x-docs.example name="livewire.toasts" :files="['resources/views/components/demos/⚡toasts.blade.php']" />

<p>
    Los toasts necesitan <code>&lt;x-nozenv::toaster /&gt;</code> una vez en tu layout. La API de JavaScript está en la página
    <a href="{{ route('docs.show', 'components/toaster') }}" wire:navigate>Toaster</a>.
</p>

<h2 id="loading">Estados de carga</h2>

<p>
    <code>spinner</code> en un botón lo desactiva y muestra un indicador de carga mientras se ejecuta su acción. Los detalles están en la
    página <a href="{{ route('docs.show', 'components/button') }}" wire:navigate>Button</a>.
</p>

<x-docs.example name="livewire.loading" :files="['resources/views/components/demos/⚡loading.blade.php']" />

<h2 id="navigate">Navegación SPA</h2>

<p>
    Añade <code>navigate</code> a <code>nav.link</code>, <code>nav.brand</code>, <code>sidebar.link</code>, <code>dropdown.item</code> o
    <code>breadcrumb.item</code> para generar <code>wire:navigate</code>. Esta wiki lo usa en la barra lateral: las páginas cambian sin
    recarga completa y el tema se vuelve a aplicar después de cada navegación.
</p>

<x-docs.code>
    @verbatim
        <x-nozenv::sidebar.link href="/settings" icon="settings" navigate>Settings</x-nozenv::sidebar.link>
    @endverbatim
</x-docs.code>

<h2 id="assets">Páginas sin componentes Livewire</h2>

<x-nozenv::alert variant="warning" class="docs-note" title="Alpine forma parte de los assets de Livewire">
    Livewire solo inyecta sus assets, y con ellos Alpine, en las páginas que renderizan algún componente Livewire. Si tu layout también
    sirve páginas Blade puras, añade <code>@@livewireStyles</code> y <code>@@livewireScripts</code> para que los componentes interactivos
    funcionen en todas.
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
