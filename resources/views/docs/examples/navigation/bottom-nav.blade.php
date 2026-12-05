{{-- A phone-sized frame. In an app, the bar goes in the bottom slot of layout.app. --}}
<div class="mx-auto flex h-80 max-w-xs flex-col overflow-hidden rounded-nz border border-nz-border">
    <div class="flex-1 space-y-2 overflow-y-auto p-4 font-nz text-sm text-nz-muted">
        <p class="text-nz-fg">Home</p>
        <p>The bar hides itself from lg up; lg:flex! keeps it visible in this preview only.</p>
    </div>

    <x-nozenv::bottom-nav class="lg:flex!">
        <x-nozenv::bottom-nav.item href="#" icon="house" active>Home</x-nozenv::bottom-nav.item>
        <x-nozenv::bottom-nav.item href="#" icon="arrow-left-right">Transactions</x-nozenv::bottom-nav.item>
        <x-nozenv::bottom-nav.item href="#" icon="piggy-bank">Budgets</x-nozenv::bottom-nav.item>
        <x-nozenv::bottom-nav.item href="#" icon="chart-pie">Reports</x-nozenv::bottom-nav.item>
        <x-nozenv::bottom-nav.item href="#" icon="settings">Settings</x-nozenv::bottom-nav.item>
    </x-nozenv::bottom-nav>
</div>
