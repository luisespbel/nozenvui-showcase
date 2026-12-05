<fieldset class="flex flex-col gap-3">
    <x-nozenv::radio name="billing" value="monthly" label="Monthly" error="Choose a billing cycle." />
    <x-nozenv::radio name="billing" value="yearly" label="Yearly" error="Choose a billing cycle." />
    <x-nozenv::error message="Choose a billing cycle." />
</fieldset>
