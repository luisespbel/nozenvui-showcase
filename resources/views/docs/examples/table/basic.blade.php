@php
    $services = [
        ['name' => 'api-gateway', 'status' => 'running', 'latency' => 42],
        ['name' => 'billing', 'status' => 'degraded', 'latency' => 318],
        ['name' => 'search', 'status' => 'running', 'latency' => 67],
        ['name' => 'mailer', 'status' => 'failed', 'latency' => null],
    ];
    $statuses = ['running' => 'success', 'degraded' => 'warning', 'failed' => 'error'];
@endphp

<x-nozenv::table striped>
    <x-slot:header>
        <x-nozenv::table.head>Service</x-nozenv::table.head>
        <x-nozenv::table.head>Status</x-nozenv::table.head>
        <x-nozenv::table.head align="right">Latency</x-nozenv::table.head>
    </x-slot:header>

    @foreach ($services as $service)
        <x-nozenv::table.row>
            <x-nozenv::table.cell class="text-nz-fg">{{ $service['name'] }}</x-nozenv::table.cell>
            <x-nozenv::table.cell>
                <x-nozenv::badge :variant="$statuses[$service['status']]">{{ $service['status'] }}</x-nozenv::badge>
            </x-nozenv::table.cell>
            <x-nozenv::table.cell align="right">{{ $service['latency'] ? $service['latency'].' ms' : '—' }}</x-nozenv::table.cell>
        </x-nozenv::table.row>
    @endforeach
</x-nozenv::table>
