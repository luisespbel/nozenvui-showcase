@props([
    'code' => null,
    'lang' => 'blade',
    'filename' => null,
    'framed' => true,
])

{{-- Pass the code as a prop or in the slot; wrap Blade snippets in @verbatim so they are shown, not rendered. --}}
@php
    $source = \App\Docs\Highlighter::dedent($code ?? (string) $slot);
@endphp

<div
    x-data="{ copied: false }"
    {{ $attributes->class(['relative group bg-nz-bg', 'border border-nz-border rounded-nz overflow-hidden' => $framed]) }}
>
    @if($filename)
        <div class="px-4 py-2 border-b border-nz-border font-nz text-xs text-nz-subtle">{{ $filename }}</div>
    @endif

    <button
        type="button"
        x-on:click="navigator.clipboard.writeText(@js($source)); copied = true; setTimeout(() => copied = false, 1500)"
        class="absolute right-2 {{ $filename ? 'top-10' : 'top-2' }} inline-flex items-center gap-1 px-1.5 py-1 rounded-nz font-nz text-[11px] text-nz-faint bg-nz-surface border border-nz-border opacity-0 group-hover:opacity-100 focus-visible:opacity-100 hover:text-nz-fg transition"
    >
        <span x-show="!copied" class="inline-flex items-center gap-1"><x-nozenv::icon name="copy" :size="11" /> {{ __('docs.ui.copy') }}</span>
        <span x-show="copied" x-cloak class="inline-flex items-center gap-1 text-nz-success"><x-nozenv::icon name="check" :size="11" /> {{ __('docs.ui.copied') }}</span>
    </button>

    {!! app(\App\Docs\Highlighter::class)->highlight($source, $lang) !!}
</div>
