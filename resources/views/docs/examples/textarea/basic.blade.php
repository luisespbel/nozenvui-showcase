<div class="grid max-w-lg gap-4 sm:grid-cols-2">
    <div>
        <x-nozenv::label for="note">Note</x-nozenv::label>
        <x-nozenv::textarea id="note" name="note" placeholder="Add a note…" />
    </div>

    <div>
        <x-nozenv::label for="address">Address</x-nozenv::label>
        <x-nozenv::textarea id="address" name="address" rows="5">221B Baker Street
London</x-nozenv::textarea>
    </div>
</div>
