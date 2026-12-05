{{-- transform-gpu makes the frame the containing block of the fixed fab, so it stays inside this preview. --}}
<div class="relative mx-auto h-72 max-w-xs overflow-hidden rounded-nz border border-nz-border transform-gpu">
    <x-nozenv::empty-state icon="receipt" title="No expenses yet" />

    <x-nozenv::fab label="New expense" x-on:click="$dispatch('toast', { type: 'success', message: 'Expense created' })" />
</div>
