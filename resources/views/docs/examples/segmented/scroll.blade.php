<div class="max-w-xs">
    <x-nozenv::segmented
        name="range"
        value="month"
        label="Range"
        :options="['day' => 'Day', 'week' => 'Week', 'month' => 'Month', 'quarter' => 'Quarter', 'year' => 'Year', 'all' => 'All time']"
    />
</div>
