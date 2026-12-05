<?php

namespace App\Docs;

class Page
{
    /**
     * @param  list<string>  $components  Package components documented on this page.
     */
    public function __construct(
        public readonly string $section,
        public readonly string $name,
        public readonly array $components = [],
    ) {}

    /**
     * The URL slug, e.g. "components/button".
     */
    public function slug(): string
    {
        return "{$this->section}/{$this->name}";
    }

    public function title(): string
    {
        return __("docs.pages.{$this->name}");
    }

    public function sectionTitle(): string
    {
        return __("docs.sections.{$this->section}");
    }

    public function url(): string
    {
        return route('docs.show', $this->slug());
    }

    /**
     * The content view for the locale, falling back to English.
     */
    public function view(?string $locale = null): ?string
    {
        foreach (array_unique([$locale ?? app()->getLocale(), 'en']) as $candidate) {
            $view = "docs.{$candidate}.{$this->section}.{$this->name}";

            if (view()->exists($view)) {
                return $view;
            }
        }

        return null;
    }
}
