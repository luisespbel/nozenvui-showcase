<div class="grid max-w-2xl gap-4 sm:grid-cols-3">
    {{-- A list of strings: the value is the text --}}
    <x-nozenv::combobox name="city" :options="['Bogotá', 'Lima', 'Santiago']" />

    {{-- value => label pairs, as $users->pluck('name', 'id') returns --}}
    <x-nozenv::combobox name="user" :value="2" :options="[1 => 'Ada Lovelace', 2 => 'Grace Hopper', 3 => 'Alan Turing']" />

    {{-- Arrays with value and label --}}
    <x-nozenv::combobox
        name="plan"
        value="pro"
        :options="[
            ['value' => 'free', 'label' => 'Free'],
            ['value' => 'pro', 'label' => 'Pro'],
        ]"
    />
</div>
