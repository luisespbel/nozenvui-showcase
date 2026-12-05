<?php

namespace App\Docs;

use Illuminate\Support\Facades\Cache;
use Phiki\Grammar\Grammar;
use Phiki\Phiki;
use Phiki\Theme\Theme;

class Highlighter
{
    /**
     * Short language names accepted in the docs, mapped to Phiki grammars.
     *
     * @var array<string, string>
     */
    protected const array ALIASES = ['bash' => 'shellscript', 'sh' => 'shellscript', 'js' => 'javascript'];

    public function __construct(protected Phiki $phiki) {}

    /**
     * Highlight code for both themes; the dark colors are exposed as CSS variables.
     */
    public function highlight(string $code, string $language = 'blade'): string
    {
        $code = self::dedent($code);
        $grammar = Grammar::tryFrom(self::ALIASES[$language] ?? $language) ?? Grammar::Txt;

        return Cache::rememberForever('docs.code.'.md5($grammar->value.$code), fn (): string => $this->phiki
            ->codeToHtml($code, $grammar, ['light' => Theme::GithubLight, 'dark' => Theme::GithubDark])
            ->toString());
    }

    /**
     * Trim surrounding blank lines and the indentation shared by every line.
     *
     * Blade trims a slot, so its first line loses the indentation the other
     * lines still have; in that case the shared indent comes from the rest.
     */
    public static function dedent(string $code): string
    {
        $code = preg_replace('/^(?:[ \t]*\n)+/', '', str_replace("\r\n", "\n", $code));
        $lines = explode("\n", rtrim($code));

        $indentOf = fn (string $line): int => strlen($line) - strlen(ltrim($line, ' '));
        $sharedIndent = fn (array $lines): int => collect($lines)
            ->filter(fn (string $line): bool => trim($line) !== '')
            ->map($indentOf)
            ->min() ?? 0;

        $indent = $sharedIndent($lines);
        $rest = array_slice($lines, 1);

        if ($indent === 0 && $indentOf($lines[0]) === 0 && $sharedIndent($rest) > 0) {
            $restIndent = $sharedIndent($rest);
            $lines = [$lines[0], ...array_map(fn (string $line): string => substr($line, $restIndent), $rest)];
        }

        return rtrim(implode("\n", array_map(fn (string $line): string => substr($line, $indent), $lines)));
    }
}
