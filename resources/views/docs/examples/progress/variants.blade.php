<div class="max-w-md space-y-3">
    <x-nozenv::progress :value="35" label="Storage used" />
    <x-nozenv::progress :value="60" variant="success" label="Goal reached" />
    <x-nozenv::progress :value="85" variant="warning" label="Quota used" />
    <x-nozenv::progress :value="100" variant="destructive" label="Limit reached" />
</div>
