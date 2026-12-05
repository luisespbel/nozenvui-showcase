<?php

use App\Docs\ComponentProps;
use App\Docs\Navigation;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Nozenvui\Support\ComponentCatalog;

/**
 * Every component file of the package, as a dotted name: "modal.panel", "card".
 *
 * @return list<string>
 */
function packageComponents(): array
{
    $catalog = app(ComponentCatalog::class);

    return collect($catalog->names())
        ->flatMap(fn (string $name): array => $catalog->files($name))
        ->map(fn (string $file): string => str_replace(['/index.blade.php', '.blade.php', '/'], ['', '', '.'], $file))
        ->unique()
        ->values()
        ->all();
}

test('every package component has a wiki page', function () {
    $documented = app(Navigation::class)->pages()->flatMap(fn ($page) => $page->components)->all();

    expect(app(ComponentCatalog::class)->names())->each->toBeIn($documented);
});

test('every prop has a description in every locale', function () {
    $missing = [];

    foreach (packageComponents() as $component) {
        foreach (app(ComponentProps::class)->for($component) as $prop) {
            foreach (SetLocale::LOCALES as $locale) {
                $key = ComponentProps::translationKey($component, $prop['name']);

                if (! trans()->hasForLocale($key, $locale)) {
                    $missing[] = "{$locale}: {$key}";
                }
            }
        }
    }

    expect($missing)->toBe([]);
});

test('every live example referenced by a page exists', function () {
    $missing = collect(File::allFiles(resource_path('views/docs')))
        ->flatMap(fn ($file) => Str::matchAll('/<x-docs\.example\s+name="([\w.\-]+)"/', $file->getContents()))
        ->unique()
        ->reject(fn (string $name): bool => view()->exists("docs.examples.{$name}"))
        ->values()
        ->all();

    expect($missing)->toBe([]);
});

test('extra example sources exist', function () {
    $missing = collect(File::allFiles(resource_path('views/docs')))
        ->flatMap(fn ($file) => Str::matchAll("/'(resources\/views\/components\/demos\/[^']+)'/", $file->getContents()))
        ->unique()
        ->reject(fn (string $path): bool => is_file(base_path($path)))
        ->values()
        ->all();

    expect($missing)->toBe([]);
});

test('docs translation files have the same keys in every locale', function (string $file) {
    $english = Arr::dot(require lang_path("en/{$file}.php"));
    $spanish = Arr::dot(require lang_path("es/{$file}.php"));

    expect(array_keys($spanish))->toEqualCanonicalizing(array_keys($english));
})->with(['docs', 'props']);

test('every page is written in every locale', function () {
    $missing = app(Navigation::class)->pages()
        ->crossJoin(SetLocale::LOCALES)
        ->reject(fn (array $pair): bool => view()->exists("docs.{$pair[1]}.{$pair[0]->section}.{$pair[0]->name}"))
        ->map(fn (array $pair): string => "{$pair[1]}: {$pair[0]->slug()}")
        ->values()
        ->all();

    expect($missing)->toBe([]);
});
