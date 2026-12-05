@php($month = now()->startOfMonth())

{{-- Weeks start on Sunday --}}
<x-nozenv::calendar :month="$month" :week-start="0" class="max-w-md">
    @foreach(range(1, $month->daysInMonth) as $dayOfMonth)
        <x-nozenv::calendar.day :date="$month->copy()->day($dayOfMonth)" />
    @endforeach
</x-nozenv::calendar>
