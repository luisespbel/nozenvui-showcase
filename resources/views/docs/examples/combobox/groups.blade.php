<div class="max-w-xs">
    <x-nozenv::label for="category">Category</x-nozenv::label>
    <x-nozenv::combobox
        id="category"
        name="category"
        value="groceries"
        :options="[
            ['value' => 'salary', 'label' => 'Nómina', 'group' => 'Income'],
            ['value' => 'refunds', 'label' => 'Refunds', 'group' => 'Income'],
            ['value' => 'groceries', 'label' => 'Groceries', 'group' => 'Expenses'],
            ['value' => 'restaurants', 'label' => 'Restaurants', 'group' => 'Expenses'],
            ['value' => 'transport', 'label' => 'Transport', 'group' => 'Expenses'],
        ]"
    />
</div>
