<?php

use Livewire\Component;
use Nozenvui\Concerns\InteractsWithToasts;

new class extends Component
{
    use InteractsWithToasts;

    public function deploy(): void
    {
        sleep(1);

        $this->toast('Deployment finished.', 'success');
    }
};
?>

<div class="flex flex-wrap gap-3">
    <x-nozenv::button variant="accent" wire:click="deploy" spinner>Deploy (1s)</x-nozenv::button>
</div>
