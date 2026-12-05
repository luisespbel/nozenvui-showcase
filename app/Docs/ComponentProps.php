<?php

namespace App\Docs;

use Illuminate\Support\Str;
use InvalidArgumentException;

class ComponentProps
{
    /**
     * Props declared in a component's @props block, read from the file the
     * application actually renders (published overrides included).
     *
     * @return list<array{name: string, attribute: string, default: ?string, required: bool, description: string}>
     */
    public function for(string $component): array
    {
        $path = $this->path($component);

        if ($path === null || ! preg_match('/@props\(\[(.*?)\]\)/s', file_get_contents($path), $block)) {
            return [];
        }

        preg_match_all("/'([A-Za-z]\w*)'(?:\s*=>\s*(\[[^\]]*\]|'[^']*'|[^,\n]+))?\s*,?/", $block[1], $matches, PREG_SET_ORDER);

        return array_map(fn (array $match): array => [
            'name' => $match[1],
            'attribute' => Str::kebab($match[1]),
            'default' => isset($match[2]) ? trim($match[2]) : null,
            'required' => ! isset($match[2]),
            'description' => __(self::translationKey($component, $match[1])),
        ], $matches);
    }

    /**
     * Translation key holding a prop description, e.g. "props.modal/panel.title".
     */
    public static function translationKey(string $component, string $prop): string
    {
        return 'props.'.str_replace('.', '/', $component).'.'.$prop;
    }

    public function path(string $component): ?string
    {
        foreach (["nozenvui::components.{$component}", "nozenvui::components.{$component}.index"] as $view) {
            try {
                return view()->getFinder()->find($view);
            } catch (InvalidArgumentException) {
                continue;
            }
        }

        return null;
    }
}
