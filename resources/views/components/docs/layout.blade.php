@props([
    'page',
])

@inject('navigation', 'App\Docs\Navigation')

@php
    $version = \App\Docs\Package::version();
@endphp

<x-nozenv::layout.app :title="$page->title()">
    <x-slot:head>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </x-slot:head>

    <x-slot:sidebar>
        <x-nozenv::sidebar class="overflow-y-auto">
            <div class="h-12 shrink-0 flex items-center gap-2 px-4 border-b border-nz-border">
                <x-nozenv::nav.brand :href="route('docs.show')" icon="terminal" navigate>nozenvui</x-nozenv::nav.brand>
                @if($version)
                    <x-nozenv::badge variant="info">v{{ $version }}</x-nozenv::badge>
                @endif
            </div>

            @foreach($navigation->sections() as $section => $pages)
                <x-nozenv::sidebar.group :label="__('docs.sections.'.$section)">
                    @foreach($pages as $item)
                        <x-nozenv::sidebar.link :href="$item->url()" :active="$item->slug() === $page->slug()" navigate>
                            {{ $item->title() }}
                        </x-nozenv::sidebar.link>
                    @endforeach
                </x-nozenv::sidebar.group>
            @endforeach
        </x-nozenv::sidebar>
    </x-slot:sidebar>

    <x-slot:nav>
        <x-nozenv::nav>
            <x-nozenv::button variant="ghost" size="sm" x-on:click="sidebarOpen = !sidebarOpen" :aria-label="__('docs.ui.toggle_sidebar')">
                <x-nozenv::icon name="panel-left" />
            </x-nozenv::button>

            <x-nozenv::breadcrumb class="hidden sm:flex">
                <x-nozenv::breadcrumb.item>{{ $page->sectionTitle() }}</x-nozenv::breadcrumb.item>
                <x-nozenv::breadcrumb.item active>{{ $page->title() }}</x-nozenv::breadcrumb.item>
            </x-nozenv::breadcrumb>

            <div class="flex-1"></div>

            <x-nozenv::button variant="outline" size="sm" x-on:click="$dispatch('nozenvui-modal-open', { name: 'docs-search' })">
                <x-nozenv::icon name="search" :size="13" />
                <span class="hidden sm:inline">{{ __('docs.ui.search') }}</span>
                <kbd class="hidden sm:inline text-[10px] text-nz-faint">⌘K</kbd>
            </x-nozenv::button>

            <x-nozenv::dropdown>
                <x-nozenv::dropdown.trigger>
                    <x-nozenv::button variant="ghost" size="sm" :aria-label="__('docs.ui.language')">
                        <x-nozenv::icon name="languages" :size="14" />
                        {{ strtoupper(app()->getLocale()) }}
                    </x-nozenv::button>
                </x-nozenv::dropdown.trigger>
                <x-nozenv::dropdown.menu align="right" class="min-w-36">
                    @foreach(__('docs.locales') as $code => $language)
                        <x-nozenv::dropdown.item :href="route('locale.switch', $code)" :icon="app()->getLocale() === $code ? 'check' : null">
                            {{ $language }}
                        </x-nozenv::dropdown.item>
                    @endforeach
                </x-nozenv::dropdown.menu>
            </x-nozenv::dropdown>

            <x-nozenv::theme.toggle />

            <a href="https://github.com/LuisEspBel/nozenvui" class="p-1.5 rounded-nz text-nz-muted hover:text-nz-fg hover:bg-nz-elevated transition-colors" aria-label="{{ __('docs.ui.github') }}">
                <x-nozenv::icon name="github" :size="15" />
            </a>
        </x-nozenv::nav>
    </x-slot:nav>

    <div class="max-w-3xl mx-auto px-4 py-10 sm:px-8">
        {{ $slot }}
    </div>

    <x-slot:scripts>
        <x-docs.search />
        <x-nozenv::toaster />
        @livewireScripts
    </x-slot:scripts>
</x-nozenv::layout.app>
