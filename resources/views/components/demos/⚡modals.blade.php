<?php

use Livewire\Component;
use Nozenvui\Concerns\InteractsWithToasts;

new class extends Component
{
    use InteractsWithToasts;

    public bool $showDelete = false;

    public function openInvite(): void
    {
        $this->dispatch('nozenvui-modal-open', name: 'invite');
    }

    public function delete(): void
    {
        $this->showDelete = false;

        $this->toast('Project deleted.', 'error', 'Deleted');
    }
};
?>

<div class="flex flex-wrap gap-3">
    <x-nozenv::button variant="destructive" wire:click="$set('showDelete', true)">Delete project</x-nozenv::button>
    <x-nozenv::button wire:click="openInvite">Invite member</x-nozenv::button>

    {{-- Bound to a boolean property --}}
    <x-nozenv::modal wire:model="showDelete">
        <x-nozenv::modal.panel title="Delete project">
            <x-nozenv::modal.body>
                <p class="font-nz text-sm text-nz-muted">This removes every deployment. It cannot be undone.</p>
            </x-nozenv::modal.body>
            <x-nozenv::modal.footer>
                <x-nozenv::modal.close>
                    <x-nozenv::button variant="ghost">Cancel</x-nozenv::button>
                </x-nozenv::modal.close>
                <x-nozenv::button variant="destructive" wire:click="delete" spinner>Delete</x-nozenv::button>
            </x-nozenv::modal.footer>
        </x-nozenv::modal.panel>
    </x-nozenv::modal>

    {{-- Opened by name from PHP --}}
    <x-nozenv::modal name="invite">
        <x-nozenv::modal.panel title="Invite member">
            <x-nozenv::modal.body>
                <x-nozenv::input type="email" placeholder="teammate@example.com" autofocus />
            </x-nozenv::modal.body>
            <x-nozenv::modal.footer>
                <x-nozenv::modal.close>
                    <x-nozenv::button variant="accent">Send invite</x-nozenv::button>
                </x-nozenv::modal.close>
            </x-nozenv::modal.footer>
        </x-nozenv::modal.panel>
    </x-nozenv::modal>
</div>
