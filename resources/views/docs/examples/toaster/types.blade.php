<div x-data class="flex flex-wrap items-center gap-2">
    <x-nozenv::button size="sm" x-on:click="$dispatch('toast', { message: 'Build queued.' })">Info</x-nozenv::button>
    <x-nozenv::button size="sm" x-on:click="$dispatch('toast', { type: 'success', title: 'Deployed', message: 'api-gateway is live.' })">Success</x-nozenv::button>
    <x-nozenv::button size="sm" x-on:click="$dispatch('toast', { type: 'warning', message: 'Quota at 90%.', duration: 8000 })">Warning</x-nozenv::button>
    <x-nozenv::button size="sm" x-on:click="$dispatch('toast', { type: 'error', message: 'Connection lost.' })">Error</x-nozenv::button>
</div>
