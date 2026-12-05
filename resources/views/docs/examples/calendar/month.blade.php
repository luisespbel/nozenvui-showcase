@php
    $month = now()->startOfMonth();
    $selected = $month->copy()->day(10);

    // Day of the month => what it holds
    $bills = [1 => 'Rent due', 20 => 'Internet due'];
    $income = [15 => 'Salary'];
@endphp

<x-nozenv::calendar :month="$month" class="max-w-md">
    @foreach(range(1, $month->daysInMonth) as $dayOfMonth)
        @php
            $day = $month->copy()->day($dayOfMonth);
            $label = collect([$day->translatedFormat('j F Y'), $bills[$dayOfMonth] ?? null, $income[$dayOfMonth] ?? null])->filter()->join(', ');
        @endphp

        <x-nozenv::calendar.day :date="$day" :selected="$day->isSameDay($selected)" :label="$label">
            @isset($bills[$dayOfMonth])
                <x-nozenv::calendar.marker icon="receipt" color="warning" />
            @endisset
            @isset($income[$dayOfMonth])
                <x-nozenv::calendar.marker icon="banknote" color="success" />
            @endisset
        </x-nozenv::calendar.day>
    @endforeach
</x-nozenv::calendar>
