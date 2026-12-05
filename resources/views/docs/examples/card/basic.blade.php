<x-nozenv::card class="max-w-md">
    <x-nozenv::card.header class="flex items-center justify-between">
        <span class="font-nz text-sm text-nz-fg">api-gateway</span>
        <x-nozenv::badge variant="success">running</x-nozenv::badge>
    </x-nozenv::card.header>
    <x-nozenv::card.body class="font-nz text-sm text-nz-muted">
        3 replicas behind the load balancer. Last deployed 2 hours ago.
    </x-nozenv::card.body>
    <x-nozenv::card.footer class="flex justify-end gap-2">
        <x-nozenv::button variant="ghost" size="sm">Logs</x-nozenv::button>
        <x-nozenv::button variant="accent" size="sm">Redeploy</x-nozenv::button>
    </x-nozenv::card.footer>
</x-nozenv::card>
