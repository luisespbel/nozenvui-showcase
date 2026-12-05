<?php

use Carbon\CarbonImmutable;
use Livewire\Component;

new class extends Component
{
    public string $month;

    public ?string $selected = null;

    public function mount(): void
    {
        $this->month = now()->format('Y-m');
    }

    public function previousMonth(): void
    {
        $this->month = $this->firstDay()->subMonth()->format('Y-m');
    }

    public function nextMonth(): void
    {
        $this->month = $this->firstDay()->addMonth()->format('Y-m');
    }

    public function select(string $date): void
    {
        $this->selected = $date;
    }

    public function firstDay(): CarbonImmutable
    {
        return CarbonImmutable::createFromFormat('!Y-m', $this->month)->locale(app()->getLocale());
    }

    /**
     * Days of the month with a payment, as the app would load them.
     *
     * @return array<int, string>
     */
    public function payments(): array
    {
        return [1 => 'Rent', 15 => 'Credit card', $this->firstDay()->daysInMonth => 'Savings transfer'];
    }
};
?>

<div class="max-w-md space-y-3">
    <div class="flex items-center gap-2">
        <x-nozenv::button size="sm" variant="ghost" wire:click="previousMonth" aria-label="Previous month">
            <x-nozenv::icon name="chevron-left" :size="14" />
        </x-nozenv::button>
        <h3 class="flex-1 text-center font-nz text-sm text-nz-fg">{{ ucfirst($this->firstDay()->translatedFormat('F Y')) }}</h3>
        <x-nozenv::button size="sm" variant="ghost" wire:click="nextMonth" aria-label="Next month">
            <x-nozenv::icon name="chevron-right" :size="14" />
        </x-nozenv::button>
    </div>

    <x-nozenv::calendar :month="$this->firstDay()">
        @foreach(range(1, $this->firstDay()->daysInMonth) as $dayOfMonth)
            @php($day = $this->firstDay()->day($dayOfMonth))

            <x-nozenv::calendar.day
                wire:key="{{ $day->toDateString() }}"
                wire:click="select('{{ $day->toDateString() }}')"
                :date="$day"
                :selected="$day->toDateString() === $selected"
                :label="collect([$day->translatedFormat('j F Y'), $this->payments()[$dayOfMonth] ?? null])->filter()->join(', ')"
            >
                @isset($this->payments()[$dayOfMonth])
                    <x-nozenv::calendar.marker icon="repeat" color="accent" />
                @endisset
            </x-nozenv::calendar.day>
        @endforeach
    </x-nozenv::calendar>

    <p class="font-nz text-xs text-nz-muted">
        Selected: <span class="text-nz-fg">{{ $selected ?? 'none' }}</span>
    </p>
</div>
