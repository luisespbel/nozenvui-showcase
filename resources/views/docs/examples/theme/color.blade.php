@php
    use Nozenvui\Support\ThemeColor;
@endphp

<div class="overflow-x-auto">
    <table class="w-full font-nz text-xs">
        <thead class="text-left text-nz-subtle">
            <tr><th class="py-1 pr-4 font-normal">Token</th><th class="py-1 pr-4 font-normal">light</th><th class="py-1 font-normal">dark</th></tr>
        </thead>
        <tbody class="text-nz-muted">
            @foreach(['bg', 'surface', 'accent'] as $token)
                @php($color = ThemeColor::of($token))
                <tr>
                    <td class="py-1 pr-4 text-nz-fg">{{ $token }}</td>
                    @foreach(['light', 'dark'] as $scheme)
                        <td class="py-1 pr-4">
                            <span class="inline-flex items-center gap-2">
                                <span class="size-3 rounded-nz border border-nz-border" style="background: {{ $color[$scheme] }}"></span>
                                {{ $color[$scheme] }}
                            </span>
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
