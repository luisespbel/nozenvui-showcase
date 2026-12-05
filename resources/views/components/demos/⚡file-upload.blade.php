<?php

use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Nozenvui\Concerns\InteractsWithToasts;

new class extends Component
{
    use InteractsWithToasts, WithFileUploads;

    public bool $showReceipt = false;

    public ?TemporaryUploadedFile $receipt = null;

    public function save(): void
    {
        $this->validate([
            'receipt' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:1024'],
        ]);

        // A real app would store it: $this->receipt->store('receipts');
        $this->toast("Receipt {$this->receipt->getClientOriginalName()} attached.", 'success');

        $this->reset('receipt', 'showReceipt');
    }
};
?>

<div>
    <x-nozenv::button variant="accent" wire:click="$set('showReceipt', true)">
        <x-nozenv::icon name="paperclip" :size="14" /> Attach receipt
    </x-nozenv::button>

    <x-nozenv::modal wire:model="showReceipt">
        <x-nozenv::modal.panel title="Attach receipt" side="responsive">
            <form wire:submit="save">
                <x-nozenv::modal.body class="space-y-2">
                    <x-nozenv::label for="receipt">Receipt</x-nozenv::label>
                    <x-nozenv::file-upload
                        id="receipt"
                        wire:model="receipt"
                        accept="image/*,.pdf"
                        label="Drop the receipt here or click to choose it"
                        hint="An image or a PDF, up to 1 MB"
                    />
                </x-nozenv::modal.body>
                <x-nozenv::modal.footer>
                    <x-nozenv::button type="button" variant="ghost" wire:click="$set('receipt', null)">Clear</x-nozenv::button>
                    <x-nozenv::button type="submit" variant="accent" spinner="save">Save</x-nozenv::button>
                </x-nozenv::modal.footer>
            </form>
        </x-nozenv::modal.panel>
    </x-nozenv::modal>
</div>
