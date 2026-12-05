@php
    $positions = ['top-left', 'top-center', 'top-right', 'bottom-left', 'bottom-center', 'bottom-right'];
    $event = config('nozenvui.toast.event');
@endphp

{{--
    Only for this preview: six toasters inside a frame (transform-gpu contains their fixed position), each listening to
    its own event so a button reaches one of them. In an app, place a single toaster in the layout.
--}}
<div class="relative h-72 overflow-hidden rounded-nz border border-nz-border transform-gpu">
    <div x-data class="grid grid-cols-3 gap-2 p-4 pt-24">
        @foreach($positions as $position)
            <x-nozenv::button size="sm" variant="outline" x-on:click="$dispatch('toast-{{ $position }}', { message: '{{ $position }}' })">
                {{ $position }}
            </x-nozenv::button>
        @endforeach
    </div>

    @foreach($positions as $position)
        @php(config(['nozenvui.toast.event' => "toast-{$position}"]))
        <x-nozenv::toaster :position="$position" />
    @endforeach

    @php(config(['nozenvui.toast.event' => $event]))
</div>
