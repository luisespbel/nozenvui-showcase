<div class="max-w-xs">
    <x-nozenv::label for="tshirt-size">Size</x-nozenv::label>
    <x-nozenv::picker id="tshirt-size" name="size" value="m" :columns="4">
        <x-slot:preview>
            <span x-show="selected == 's'" x-cloak>Small</span>
            <span x-show="selected == 'm'" x-cloak>Medium</span>
            <span x-show="selected == 'l'" x-cloak>Large</span>
            <span x-show="selected == 'xl'" x-cloak>Extra large</span>
        </x-slot:preview>

        <x-nozenv::picker.option value="s" label="Small" class="font-nz text-xs">S</x-nozenv::picker.option>
        <x-nozenv::picker.option value="m" label="Medium" class="font-nz text-xs">M</x-nozenv::picker.option>
        <x-nozenv::picker.option value="l" label="Large" class="font-nz text-xs">L</x-nozenv::picker.option>
        <x-nozenv::picker.option value="xl" label="Extra large" class="font-nz text-xs">XL</x-nozenv::picker.option>
    </x-nozenv::picker>
</div>
