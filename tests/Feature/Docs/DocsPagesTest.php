<?php

use App\Docs\Navigation;
use App\Http\Middleware\SetLocale;
use Nozenvui\Toast;

test('docs root shows the first page', function () {
    $this->get(route('docs.show'))
        ->assertOk()
        ->assertSee('Introduction');
});

test('unknown pages return 404', function (string $slug) {
    $this->get("/docs/{$slug}")->assertNotFound();
})->with(['components/carousel', 'nope/button']);

test('written pages render in both locales', function (string $locale, string $slug, string $expected) {
    $this->withSession(['locale' => $locale])
        ->get(route('docs.show', $slug))
        ->assertOk()
        ->assertSee($expected);
})->with([
    ['en', 'getting-started/installation', 'Local development'],
    ['es', 'getting-started/installation', 'Desarrollo local'],
    ['en', 'components/button', 'Loading state'],
    ['es', 'components/button', 'Estado de carga'],
    ['en', 'guides/livewire', 'Forms and validation errors'],
    ['es', 'guides/livewire', 'Formularios y errores de validación'],
]);

test('the language switcher stores the locale and returns to the page', function () {
    $this->from(route('docs.show', 'components/button'))
        ->get(route('locale.switch', 'es'))
        ->assertRedirect(route('docs.show', 'components/button'))
        ->assertSessionHas('locale', 'es');

    $this->get(route('docs.show', 'components/button'))
        ->assertSee('Variantes')
        ->assertSee('Buscar');
});

test('unsupported locales are rejected', function () {
    $this->get('/locale/fr')->assertNotFound();
});

test('package component strings follow the wiki locale', function () {
    $this->withSession(['locale' => 'es'])
        ->get(route('docs.show', 'guides/livewire'))
        ->assertSee('placeholder="Buscar..."', false);
});

test('the layout renders navigation, search and live examples', function () {
    $this->get(route('docs.show', 'components/button'))
        ->assertOk()
        ->assertSee('aria-current="page"', false)
        ->assertSee('docs-search', false)
        ->assertSee('class="phiki', false)
        ->assertSeeLivewire('demos.loading')
        ->assertSee('⚡loading.blade.php');
});

test('the search index lists every page in the active locale', function () {
    app()->setLocale('es');

    $index = app(Navigation::class)->searchIndex();

    expect($index)->toHaveCount(app(Navigation::class)->pages()->count())
        ->and(collect($index)->pluck('title'))->toContain('Instalación', 'Gráficas');
});

test('previous and next links follow the sidebar order', function () {
    $this->get(route('docs.show', 'getting-started/installation'))
        ->assertSeeInOrder(['Previous', 'Introduction', 'Next', 'Setup']);
});

test('flashed toasts are shown after a redirect', function () {
    Toast::flash('Welcome back', 'success');

    $this->get(route('docs.show', 'components/button'))->assertSee('Welcome back', false);
});

test('every page renders in every locale', function (string $locale) {
    app()->setLocale($locale);

    foreach (app(Navigation::class)->pages() as $page) {
        $this->withSession(['locale' => $locale])
            ->get($page->url())
            ->assertOk()
            ->assertSee($page->title());
    }
})->with(SetLocale::LOCALES);
