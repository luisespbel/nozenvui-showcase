<?php

use Livewire\Component;
use Nozenvui\Concerns\InteractsWithToasts;
use Nozenvui\Toast;

new class extends Component
{
    use InteractsWithToasts;

    public function notify(string $type): void
    {
        $this->toast("A {$type} toast sent from PHP.", $type);
    }

    public function saveAndRedirect(): void
    {
        Toast::flash('This toast survived a wire:navigate redirect.', 'success', 'Redirected');

        $this->redirectRoute('docs.show', 'guides/livewire', navigate: true);
    }
};
?>

<div class="flex flex-wrap gap-3">
    <x-nozenv::button wire:click="notify('success')">Success</x-nozenv::button>
    <x-nozenv::button wire:click="notify('warning')">Warning</x-nozenv::button>
    <x-nozenv::button wire:click="notify('error')">Error</x-nozenv::button>
    <x-nozenv::button variant="accent" wire:click="saveAndRedirect" spinner>Flash and redirect</x-nozenv::button>
</div>
