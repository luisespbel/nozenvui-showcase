<div class="grid sm:grid-cols-2 gap-4 max-w-lg">
    <x-nozenv::input name="name" placeholder="Project name" />
    <x-nozenv::input name="password" type="password" placeholder="Password" />
    <x-nozenv::input name="domain" value="read-only.test" readonly />
    <x-nozenv::input name="disabled" placeholder="Disabled" disabled />
</div>
