<div class="grid max-w-lg gap-4 sm:grid-cols-2">
    <div>
        <x-nozenv::label for="account" required>Account</x-nozenv::label>
        <x-nozenv::combobox id="account" name="account" value="Checking" :clearable="false" :options="['Checking', 'Savings', 'Credit card']" />
    </div>

    <div>
        <x-nozenv::label for="currency">Currency</x-nozenv::label>
        <x-nozenv::combobox id="currency" name="currency" value="MXN" :disabled="true" :options="['MXN', 'USD', 'EUR']" />
    </div>
</div>
