@props([
    'name',
    'files' => [],
])

{{--
    Live example from resources/views/docs/examples/{name}.blade.php ("button.variants").
    The Code tab shows that file plus any extra source in $files (paths relative to base_path()).
--}}
@php
    $view = "docs.examples.{$name}";
    $sources = collect([view()->getFinder()->find($view), ...array_map(base_path(...), $files)])
        ->mapWithKeys(fn (string $path): array => [basename($path) => file_get_contents($path)]);
@endphp

<div x-data="{ tab: 'preview' }" class="border border-nz-border rounded-nz overflow-hidden">
    <div class="flex items-center gap-1 px-2 border-b border-nz-border bg-nz-surface" role="tablist">
        @foreach(['preview' => 'eye', 'code' => 'code'] as $tab => $icon)
            <button
                type="button"
                role="tab"
                x-on:click="tab = @js($tab)"
                x-bind:aria-selected="tab === @js($tab)"
                x-bind:class="tab === @js($tab) ? 'text-nz-fg border-nz-accent' : 'text-nz-subtle border-transparent hover:text-nz-muted'"
                class="inline-flex items-center gap-1.5 px-2 py-2 -mb-px border-b font-nz text-xs transition-colors"
            >
                <x-nozenv::icon :name="$icon" :size="12" />
                {{ __("docs.ui.{$tab}") }}
            </button>
        @endforeach
    </div>

    <div x-show="tab === 'preview'" class="p-6 bg-nz-bg">
        @include($view)
    </div>

    <div x-show="tab === 'code'" x-cloak class="divide-y divide-nz-border">
        @foreach($sources as $filename => $source)
            <x-docs.code :code="$source" :filename="$sources->count() > 1 ? $filename : null" :framed="false" />
        @endforeach
    </div>
</div>
