@props([
    'components',
])

{{-- One table per component, read from its @props block with translated descriptions. --}}
@inject('reader', 'App\Docs\ComponentProps')

@foreach((array) $components as $component)
    <h3 id="props-{{ str_replace('.', '-', $component) }}">&lt;x-nozenv::{{ $component }}&gt;</h3>

    @php($rows = $reader->for($component))

    @if($rows === [])
        <p>{{ __('docs.ui.no_props') }}</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>{{ __('docs.ui.prop') }}</th>
                    <th>{{ __('docs.ui.default') }}</th>
                    <th>{{ __('docs.ui.description') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td class="whitespace-nowrap">
                            <code>{{ $row['attribute'] }}</code>
                            @if($row['required'])
                                <x-nozenv::badge variant="warning" class="ml-1">{{ __('docs.ui.required') }}</x-nozenv::badge>
                            @endif
                        </td>
                        <td class="whitespace-nowrap">
                            @unless($row['required'])
                                <code>{{ $row['default'] }}</code>
                            @endunless
                        </td>
                        <td>{!! \Illuminate\Support\Str::inlineMarkdown($row['description'], ['html_input' => 'escape']) !!}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endforeach
