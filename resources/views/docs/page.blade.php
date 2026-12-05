<x-docs.layout :page="$page">
    <header class="mb-8 space-y-1">
        <p class="font-nz text-xs uppercase tracking-widest text-nz-accent">{{ $page->sectionTitle() }}</p>
        <h1 class="font-nz text-2xl text-nz-fg">{{ $page->title() }}</h1>
    </header>

    <article class="docs-prose">
        @if($content)
            @include($content)
        @else
            <x-nozenv::alert variant="warning">{{ __('docs.ui.missing_page') }}</x-nozenv::alert>
        @endif
    </article>

    <nav class="mt-16 pt-6 border-t border-nz-border grid grid-cols-2 gap-4 font-nz text-sm">
        <div>
            @if($previous)
                <a href="{{ $previous->url() }}" wire:navigate class="group inline-flex flex-col gap-1">
                    <span class="inline-flex items-center gap-1 text-xs text-nz-subtle">
                        <x-nozenv::icon name="arrow-left" :size="12" /> {{ __('docs.ui.previous') }}
                    </span>
                    <span class="text-nz-muted group-hover:text-nz-accent transition-colors">{{ $previous->title() }}</span>
                </a>
            @endif
        </div>
        <div class="text-right">
            @if($next)
                <a href="{{ $next->url() }}" wire:navigate class="group inline-flex flex-col items-end gap-1">
                    <span class="inline-flex items-center gap-1 text-xs text-nz-subtle">
                        {{ __('docs.ui.next') }} <x-nozenv::icon name="arrow-right" :size="12" />
                    </span>
                    <span class="text-nz-muted group-hover:text-nz-accent transition-colors">{{ $next->title() }}</span>
                </a>
            @endif
        </div>
    </nav>
</x-docs.layout>
