{{-- layout.app already provides sidebarOpen; this x-data stands in for it outside the layout. --}}
<div x-data="{ sidebarOpen: false }" class="flex items-center gap-3">
    <x-nozenv::sidebar.trigger />

    <x-nozenv::sidebar.trigger x-on:click="$dispatch('toast', { message: sidebarOpen ? 'Sidebar opened' : 'Sidebar closed' })">
        <x-nozenv::icon name="panel-left" :size="16" />
    </x-nozenv::sidebar.trigger>

    <code class="font-nz text-xs text-nz-muted" x-text="`sidebarOpen: ${sidebarOpen}`"></code>
</div>
