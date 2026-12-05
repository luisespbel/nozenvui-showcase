<?php

namespace App\Docs;

use Composer\InstalledVersions;
use Illuminate\Support\Str;

class Package
{
    public const string NAME = 'luisespbel/nozenvui';

    public static function path(string $file = ''): string
    {
        return rtrim(InstalledVersions::getInstallPath(self::NAME).'/'.$file, '/');
    }

    /**
     * The latest released version listed in the package changelog, e.g. "0.1.0-beta.1".
     */
    public static function version(): ?string
    {
        return Str::match('/^## \[(\d+\.\d+\.\d+[^\]]*)\]/m', self::changelog()) ?: null;
    }

    /**
     * The changelog entries, without the file's title and introduction.
     */
    public static function changelog(): string
    {
        $path = self::path('CHANGELOG.md');
        $changelog = is_file($path) ? file_get_contents($path) : '';
        $firstEntry = strpos($changelog, "\n## ");

        return $firstEntry === false ? $changelog : substr($changelog, $firstEntry + 1);
    }
}
