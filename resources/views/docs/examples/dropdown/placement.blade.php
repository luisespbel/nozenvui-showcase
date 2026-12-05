<div class="flex justify-end">
    <x-nozenv::dropdown>
        <x-nozenv::dropdown.trigger>
            <x-nozenv::button variant="ghost" size="sm" aria-label="More">
                <x-nozenv::icon name="ellipsis" :size="14" />
            </x-nozenv::button>
        </x-nozenv::dropdown.trigger>

        <x-nozenv::dropdown.menu align="right" side="top">
            <x-nozenv::dropdown.item icon="share-2">Share</x-nozenv::dropdown.item>
            <x-nozenv::dropdown.item icon="archive">Archive</x-nozenv::dropdown.item>
        </x-nozenv::dropdown.menu>
    </x-nozenv::dropdown>
</div>
