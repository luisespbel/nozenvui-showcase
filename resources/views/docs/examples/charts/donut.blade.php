<div class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-md">
    <x-nozenv::chart.donut :value="72" label="72%" sublabel="cpu" />
    <x-nozenv::chart.donut
        :value="6.2"
        :max="16"
        label="6.2 GB"
        sublabel="memory"
        :stats="[['label' => 'used', 'value' => '6.2 GB'], ['label' => 'total', 'value' => '16 GB']]"
    />
</div>
