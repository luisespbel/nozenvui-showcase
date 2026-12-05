<div class="max-w-xs">
    <x-nozenv::label for="slug">Slug</x-nozenv::label>
    <x-nozenv::input id="slug" name="slug" value="My Project" :show-error="false" error="invalid" />
    <x-nozenv::error message="Use lowercase letters, numbers and dashes only." />
</div>
