<?php

use Livewire\Component;

new class extends Component
{
    public string $icon = 'wallet';

    public string $color = 'accent';
};
?>

<div class="space-y-4">
    <div class="grid max-w-md gap-4 sm:grid-cols-2">
        <div>
            <x-nozenv::label for="category-color">Color</x-nozenv::label>
            <x-nozenv::color-picker
                id="category-color"
                wire:model.live="color"
                :value="$color"
                :columns="3"
                :options="[
                    'accent' => 'Teal',
                    'success' => 'Green',
                    'warning' => 'Amber',
                    'destructive' => 'Red',
                    'chart-1' => 'Chart 1',
                    'chart-2' => 'Chart 2',
                    'chart-3' => 'Chart 3',
                    'chart-4' => 'Chart 4',
                    'chart-5' => 'Chart 5',
                ]"
            />
        </div>

        <div>
            <x-nozenv::label for="category-icon">Icon</x-nozenv::label>
            {{-- The selected color tints the grid. --}}
            <x-nozenv::icon-picker
                id="category-icon"
                wire:model.live="icon"
                :value="$icon"
                :color="$color"
                :columns="4"
                :options="[
                    'wallet' => 'Wallet',
                    'shopping-cart' => 'Groceries',
                    'house' => 'Home',
                    'car' => 'Transport',
                    'utensils' => 'Restaurants',
                    'heart-pulse' => 'Health',
                    'plane' => 'Travel',
                    'gift' => 'Gifts',
                ]"
            />
        </div>
    </div>

    <div class="flex items-center gap-3 font-nz text-sm text-nz-muted">
        <x-nozenv::icon-tile :icon="$icon" :color="$color" size="lg" />
        <span>Saved as <code class="text-nz-fg">{{ $icon }}</code> and <code class="text-nz-fg">{{ $color }}</code></span>
    </div>
</div>
