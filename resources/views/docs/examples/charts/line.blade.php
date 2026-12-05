<x-nozenv::chart.line
    label="Requests per day"
    :labels="['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']"
    :series="[
        ['name' => 'api', 'data' => [120, 180, 150, 210, 190, 90, 70]],
        ['name' => 'worker', 'color' => 'violet', 'data' => [60, 90, 70, 110, 100, 40, 30]],
    ]"
/>
