@php
    // Amounts in cents, as the app stores them.
    $budgets = [
        ['name' => 'Groceries', 'spent' => 18_450, 'limit' => 40_000],
        ['name' => 'Restaurants', 'spent' => 16_900, 'limit' => 20_000],
        ['name' => 'Travel', 'spent' => 61_200, 'limit' => 50_000],
    ];
@endphp

<div class="max-w-md space-y-4">
    @foreach($budgets as $budget)
        @php
            $percent = (int) round($budget['spent'] / $budget['limit'] * 100);

            // The thresholds are the app's decision, not the component's.
            $variant = match (true) {
                $percent >= 100 => 'destructive',
                $percent >= 80 => 'warning',
                default => 'success',
            };
        @endphp

        <div class="space-y-1.5">
            <div class="flex items-center justify-between font-nz text-sm">
                <span id="budget-{{ $loop->index }}" class="text-nz-fg">{{ $budget['name'] }}</span>
                <x-nozenv::badge :variant="$variant === 'destructive' ? 'error' : $variant">{{ $percent }}%</x-nozenv::badge>
            </div>

            <x-nozenv::progress
                :value="$budget['spent']"
                :max="$budget['limit']"
                :variant="$variant"
                aria-labelledby="budget-{{ $loop->index }}"
            />
        </div>
    @endforeach
</div>
