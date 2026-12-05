<?php

use Livewire\Component;
use Nozenvui\Concerns\InteractsWithToasts;

new class extends Component
{
    use InteractsWithToasts;

    public string $name = '';

    public string $email = '';

    public string $region = '';

    public ?string $country = null;

    public string $plan = '';

    public bool $terms = false;

    public function save(): void
    {
        $this->validate([
            'name' => ['required', 'min:3'],
            'email' => ['required', 'email'],
            'region' => ['required'],
            'country' => ['required'],
            'plan' => ['required', 'in:hobby,pro'],
            'terms' => ['accepted'],
        ]);

        $this->toast("Profile for {$this->name} saved.", 'success', 'Saved');
    }

    public function setCountryFromServer(): void
    {
        $this->country = 'Mexico';
    }
};
?>

<form wire:submit="save" class="grid gap-4 sm:grid-cols-2">
    <div>
        <x-nozenv::label for="demo-name" required>Name</x-nozenv::label>
        <x-nozenv::input id="demo-name" wire:model.blur="name" placeholder="Ada Lovelace" />
    </div>

    <div>
        <x-nozenv::label for="demo-email" required>Email</x-nozenv::label>
        <x-nozenv::input id="demo-email" type="email" prefix="@" wire:model.blur="email" placeholder="ada@example.com" />
    </div>

    <div>
        <x-nozenv::label for="demo-region" required>Region</x-nozenv::label>
        <x-nozenv::select id="demo-region" wire:model="region" placeholder="Pick a region">
            <option value="mx">Mexico</option>
            <option value="us">United States</option>
        </x-nozenv::select>
    </div>

    <div>
        <x-nozenv::label required>Country</x-nozenv::label>
        <x-nozenv::combobox wire:model.live="country" :options="['Argentina', 'Chile', 'Colombia', 'Mexico', 'Peru', 'Spain']" />
        <p class="mt-1 font-nz text-xs text-nz-subtle">
            Server value: <span class="text-nz-accent">{{ $country ?? 'null' }}</span> ·
            <button type="button" wire:click="setCountryFromServer" class="underline hover:text-nz-fg">set "Mexico" from PHP</button>
        </p>
    </div>

    <div>
        <x-nozenv::label required>Plan</x-nozenv::label>
        <div class="flex gap-4">
            <x-nozenv::radio wire:model="plan" value="hobby" label="Hobby" />
            <x-nozenv::radio wire:model="plan" value="pro" label="Pro" />
        </div>
        <x-nozenv::error for="plan" />
    </div>

    <div>
        <x-nozenv::label>Terms</x-nozenv::label>
        <x-nozenv::checkbox wire:model="terms" label="I accept the terms" />
    </div>

    <div class="sm:col-span-2 flex justify-end">
        <x-nozenv::button variant="accent" type="submit" spinner="save">Save profile</x-nozenv::button>
    </div>
</form>
