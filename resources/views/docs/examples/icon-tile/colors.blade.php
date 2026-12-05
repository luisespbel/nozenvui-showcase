<div class="space-y-3">
    @foreach(['sm', 'md', 'lg'] as $size)
        <div class="flex flex-wrap items-center gap-2">
            @foreach(['default', 'accent', 'success', 'warning', 'destructive', 'chart-1', 'chart-2', 'chart-3', 'chart-4', 'chart-5'] as $color)
                <x-nozenv::icon-tile icon="wallet" :color="$color" :size="$size" :title="$color" />
            @endforeach
        </div>
    @endforeach
</div>
