@inject('navigation', 'App\Docs\Navigation')

{{-- Command palette: ⌘K / Ctrl+K, or $dispatch('nozenvui-modal-open', { name: 'docs-search' }). --}}
<x-nozenv::modal
    name="docs-search"
    x-on:keydown.window.meta.k.prevent="open = true"
    x-on:keydown.window.ctrl.k.prevent="open = true"
>
    <x-nozenv::modal.panel size="lg">
        <div
            x-data="{
                query: '',
                active: 0,
                pages: @js($navigation->searchIndex()),
                get results() {
                    const terms = this.query.toLowerCase().trim().split(/\s+/).filter(Boolean);

                    return this.pages.filter(page => {
                        const haystack = `${page.title} ${page.section} ${page.keywords}`.toLowerCase();

                        return terms.every(term => haystack.includes(term));
                    });
                },
                go(page) {
                    open = false;
                    window.Livewire ? Livewire.navigate(page.url) : (window.location.href = page.url);
                },
            }"
            x-init="$watch('open', value => value && (query = '', active = 0))"
            x-effect="query; active = 0"
        >
            <div class="flex items-center gap-2 px-4 border-b border-nz-border">
                <x-nozenv::icon name="search" class="text-nz-faint" />
                <input
                    type="text"
                    x-model="query"
                    autofocus
                    autocomplete="off"
                    placeholder="{{ __('docs.ui.search_placeholder') }}"
                    aria-label="{{ __('docs.ui.search') }}"
                    x-on:keydown.arrow-down.prevent="active = Math.min(active + 1, results.length - 1)"
                    x-on:keydown.arrow-up.prevent="active = Math.max(active - 1, 0)"
                    x-on:keydown.enter.prevent="results[active] && go(results[active])"
                    class="w-full bg-transparent py-3 font-nz text-sm text-nz-fg placeholder:text-nz-faint focus:outline-none"
                >
            </div>

            <ul class="max-h-80 overflow-y-auto py-2" role="listbox">
                <template x-for="(result, index) in results" x-bind:key="result.url">
                    <li role="option" x-bind:aria-selected="index === active">
                        <a
                            x-bind:href="result.url"
                            x-on:click.prevent="go(result)"
                            x-on:mouseenter="active = index"
                            x-bind:class="index === active ? 'bg-nz-elevated text-nz-fg' : 'text-nz-muted'"
                            class="flex items-center justify-between gap-4 px-4 py-2 font-nz text-sm"
                        >
                            <span x-text="result.title"></span>
                            <span x-text="result.section" class="text-xs text-nz-faint"></span>
                        </a>
                    </li>
                </template>

                <li x-show="results.length === 0" class="px-4 py-6 text-center font-nz text-xs text-nz-faint">
                    {{ __('docs.ui.search_empty') }}
                </li>
            </ul>
        </div>
    </x-nozenv::modal.panel>
</x-nozenv::modal>
