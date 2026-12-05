<x-nozenv::card class="max-w-lg">
    <x-nozenv::card.header class="flex items-center justify-between">
        <span class="inline-flex items-center gap-2 font-nz text-sm text-nz-fg">
            <x-nozenv::icon name="server" :size="14" class="text-nz-accent" /> api-gateway
        </span>
        <x-nozenv::badge variant="success">running</x-nozenv::badge>
    </x-nozenv::card.header>
    <x-nozenv::card.body class="space-y-4">
        <x-nozenv::chart.line :height="120" :labels="['00h', '04h', '08h', '12h', '16h', '20h']" :data="[12, 9, 31, 44, 38, 20]" />
        <div>
            <x-nozenv::label for="preview-replicas">Replicas</x-nozenv::label>
            <x-nozenv::input id="preview-replicas" type="number" value="3" suffix="pods" />
        </div>
    </x-nozenv::card.body>
    <x-nozenv::card.footer class="flex justify-end gap-2">
        <x-nozenv::button variant="ghost" size="sm">Logs</x-nozenv::button>
        <x-nozenv::button variant="accent" size="sm" x-on:click="$dispatch('toast', { type: 'success', message: 'Scaled to 3 replicas.' })">
            Apply
        </x-nozenv::button>
    </x-nozenv::card.footer>
</x-nozenv::card>
