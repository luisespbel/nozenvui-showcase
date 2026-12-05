<div class="flex flex-wrap gap-3">
    @foreach(['center', 'right', 'bottom', 'responsive'] as $side)
        <x-nozenv::modal>
            <x-nozenv::modal.trigger>
                <x-nozenv::button variant="outline">{{ $side }}</x-nozenv::button>
            </x-nozenv::modal.trigger>

            <x-nozenv::modal.panel :side="$side" title="Activity">
                <x-nozenv::modal.body class="space-y-3 font-nz text-sm text-nz-muted">
                    @foreach(range(1, 20) as $day)
                        <p>Day {{ $day }}: 3 deployments, no incidents.</p>
                    @endforeach
                </x-nozenv::modal.body>
                <x-nozenv::modal.footer>
                    <x-nozenv::modal.close>
                        <x-nozenv::button variant="accent">Done</x-nozenv::button>
                    </x-nozenv::modal.close>
                </x-nozenv::modal.footer>
            </x-nozenv::modal.panel>
        </x-nozenv::modal>
    @endforeach
</div>
