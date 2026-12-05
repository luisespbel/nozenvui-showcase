<div class="grid sm:grid-cols-2 gap-4 max-w-lg">
    <x-nozenv::select name="region" placeholder="Pick a region">
        <option value="us">us-east</option>
        <option value="eu">eu-west</option>
        <option value="sa">sa-east</option>
    </x-nozenv::select>

    <x-nozenv::select name="runtime">
        <optgroup label="PHP">
            <option>8.3</option>
            <option selected>8.4</option>
        </optgroup>
        <optgroup label="Node">
            <option>22</option>
        </optgroup>
    </x-nozenv::select>
</div>
