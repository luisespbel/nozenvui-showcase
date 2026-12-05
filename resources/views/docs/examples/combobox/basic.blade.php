<div class="grid sm:grid-cols-2 gap-4 max-w-lg">
    <x-nozenv::combobox name="country" :options="['Argentina', 'Chile', 'Colombia', 'Mexico', 'Peru', 'Spain']" />

    <x-nozenv::combobox
        name="owner"
        :value="2"
        placeholder="Assign to…"
        :options="[
            ['value' => 1, 'label' => 'Ada Lovelace'],
            ['value' => 2, 'label' => 'Grace Hopper'],
            ['value' => 3, 'label' => 'Alan Turing'],
        ]"
    />
</div>
