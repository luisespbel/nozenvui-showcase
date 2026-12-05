{{-- Live swatches of the color tokens; they follow the theme toggle. --}}
@php
    $groups = [
        'surfaces' => ['bg', 'surface', 'elevated', 'border', 'border-strong', 'ring', 'overlay'],
        'text' => ['fg', 'muted', 'subtle', 'faint'],
        'intent' => ['accent', 'success', 'warning', 'destructive'],
        'charts' => ['chart-1', 'chart-2', 'chart-3', 'chart-4', 'chart-5'],
    ];
@endphp

<div class="grid gap-6">
    @foreach($groups as $group => $tokens)
        <div>
            <p class="mb-2 font-nz text-[10px] uppercase tracking-widest text-nz-faint">{{ __("docs.tokens.{$group}") }}</p>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                @foreach($tokens as $token)
                    <div class="flex items-center gap-2 rounded-nz border border-nz-border bg-nz-surface p-2">
                        <span class="size-6 shrink-0 rounded-nz border border-nz-border-strong" style="background: var(--nz-{{ $token }})"></span>
                        <code class="font-nz text-xs text-nz-fg truncate">{{ $token }}</code>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
