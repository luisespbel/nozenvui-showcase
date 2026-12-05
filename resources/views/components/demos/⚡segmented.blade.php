<?php

use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

new class extends Component
{
    public string $type = 'expense';

    #[Url]
    public string $view = 'list';

    /**
     * @return list<array{name: string, amount: string, type: string}>
     */
    #[Computed]
    public function transactions(): array
    {
        $transactions = [
            ['name' => 'Groceries', 'amount' => '$82.40', 'type' => 'expense'],
            ['name' => 'Rent', 'amount' => '$950.00', 'type' => 'expense'],
            ['name' => 'Internet', 'amount' => '$45.00', 'type' => 'expense'],
            ['name' => 'Salary', 'amount' => '$3,200.00', 'type' => 'income'],
            ['name' => 'Refund', 'amount' => '$19.99', 'type' => 'income'],
        ];

        return array_values(array_filter($transactions, fn (array $transaction): bool => $transaction['type'] === $this->type));
    }
};
?>

<div class="space-y-4">
    <div class="flex flex-wrap items-center gap-3">
        <x-nozenv::segmented
            wire:model.live="type"
            :value="$type"
            label="Type"
            :options="['expense' => 'Expenses', 'income' => 'Income']"
        />

        {{-- #[Url] keeps the view in the address bar: reload the page and it stays. --}}
        <x-nozenv::segmented
            wire:model.live="view"
            :value="$view"
            label="View"
            :options="['list' => 'List', 'grid' => 'Grid']"
        />
    </div>

    <div @class(['grid gap-2', 'sm:grid-cols-3' => $view === 'grid'])>
        @foreach($this->transactions as $transaction)
            <div wire:key="{{ $transaction['name'] }}" class="flex items-center justify-between rounded-nz border border-nz-border bg-nz-surface px-3 py-2 font-nz text-sm">
                <span class="text-nz-fg">{{ $transaction['name'] }}</span>
                <span class="text-nz-muted">{{ $transaction['amount'] }}</span>
            </div>
        @endforeach
    </div>
</div>
