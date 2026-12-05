<div class="grid sm:grid-cols-2 gap-4 max-w-lg">
    <div>
        <x-nozenv::label for="label-name">Name</x-nozenv::label>
        <x-nozenv::input id="label-name" name="name" />
    </div>
    <div>
        <x-nozenv::label for="label-email" required>Email</x-nozenv::label>
        <x-nozenv::input id="label-email" name="email" type="email" required />
    </div>
</div>
