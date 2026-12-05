<?php

namespace App\Docs;

use Illuminate\Support\Collection;

class Navigation
{
    /**
     * Wiki sections in sidebar order. Component pages list the package
     * components they document (defaults to the page name).
     *
     * @var array<string, array<int|string, string|list<string>>>
     */
    protected const array SECTIONS = [
        'getting-started' => ['introduction', 'installation', 'setup'],
        'guides' => ['theming', 'livewire', 'customizing', 'configuration', 'localization', 'changelog'],
        'components' => [
            'alert', 'avatar', 'badge', 'breadcrumb', 'button', 'calendar', 'card',
            'charts' => ['chart'],
            'checkbox', 'combobox', 'dropdown', 'empty-state', 'error', 'fab', 'file-upload', 'icon', 'icon-tile', 'input', 'label',
            'layouts' => ['layout'],
            'modal',
            'navigation' => ['nav', 'sidebar', 'bottom-nav'],
            'picker' => ['picker', 'icon-picker', 'color-picker'],
            'progress', 'radio', 'segmented', 'select', 'stat', 'table', 'textarea', 'theme', 'toaster', 'user-menu',
        ],
    ];

    /**
     * @return Collection<string, Collection<int, Page>>
     */
    public function sections(): Collection
    {
        return collect(self::SECTIONS)->map(function (array $pages, string $section): Collection {
            return collect($pages)->map(function (string|array $value, int|string $key) use ($section): Page {
                return is_string($key)
                    ? new Page($section, $key, $value)
                    : new Page($section, $value, $section === 'components' ? [$value] : []);
            })->values();
        });
    }

    /**
     * @return Collection<int, Page>
     */
    public function pages(): Collection
    {
        return $this->sections()->flatten(1)->values();
    }

    public function find(string $slug): ?Page
    {
        return $this->pages()->first(fn (Page $page): bool => $page->slug() === $slug);
    }

    public function first(): Page
    {
        return $this->pages()->first();
    }

    public function previous(Page $page): ?Page
    {
        return $this->sibling($page, -1);
    }

    public function next(Page $page): ?Page
    {
        return $this->sibling($page, 1);
    }

    /**
     * Search index for the command palette in the active locale.
     *
     * @return list<array{title: string, section: string, url: string, keywords: string}>
     */
    public function searchIndex(): array
    {
        return $this->pages()->map(fn (Page $page): array => [
            'title' => $page->title(),
            'section' => $page->sectionTitle(),
            'url' => $page->url(),
            'keywords' => implode(' ', [$page->name, ...$page->components]),
        ])->all();
    }

    protected function sibling(Page $page, int $offset): ?Page
    {
        $pages = $this->pages();
        $index = $pages->search(fn (Page $candidate): bool => $candidate->slug() === $page->slug());

        return $index === false ? null : $pages->get($index + $offset);
    }
}
