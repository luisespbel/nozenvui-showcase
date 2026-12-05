# nozenvui showcase

A Laravel app that serves as the bilingual (English/Spanish) usage wiki of [`luisespbel/nozenvui`](../nozenvui). Every example is a live component rendered by the installed package, so the wiki also works as a manual test bed while developing the library.

- Laravel 13, Livewire 4, Tailwind CSS v4, Pest.
- Code highlighting with [Phiki](https://github.com/phikiphp/phiki), rendered on the server and cached.
- Local only: served by Herd at <https://nozenvui-showcase.test>.

## Setup

Clone this repository next to a checkout of the package (`../nozenvui`). The package is installed from that sibling checkout through a symlinked path repository, so changes in `../nozenvui` show up immediately:

```json
"repositories": [
    { "type": "path", "url": "../nozenvui", "options": { "symlink": true } }
]
```

```bash
composer setup     # install, .env, key, migrations, npm install and build
npm run dev        # or: npm run build
```

Open <https://nozenvui-showcase.test/docs>. `/` redirects there.

> If the page loads without styles, a stale `public/hot` file is pointing at a Vite server that is no longer running. Delete it or run `npm run dev`.

Code blocks are cached forever. After changing `App\Docs\Highlighter`, run `php artisan cache:clear`.

## How the wiki works

| Piece | Location |
|---|---|
| Navigation (sections, pages, order, search index) | `app/Docs/Navigation.php` |
| Page model (slug, title, view per locale) | `app/Docs/Page.php` |
| Controller: `/docs/{section}/{page}` | `app/Http/Controllers/DocsController.php` |
| Locale switch: `/locale/{en,es}`, stored in the session | `app/Http/Middleware/SetLocale.php`, `routes/web.php` |
| Page content, one file per locale | `resources/views/docs/{en,es}/{section}/{page}.blade.php` |
| Live examples, shared by both locales | `resources/views/docs/examples/{group}/{name}.blade.php` |
| Livewire demos (single-file components) | `resources/views/components/demos/⚡{name}.blade.php` |
| Wiki components: `layout`, `example`, `code`, `props`, `search` | `resources/views/components/docs/` |
| UI strings, page titles | `lang/{en,es}/docs.php` |
| Prop descriptions | `lang/{en,es}/props.php` |
| Package version and changelog | `app/Docs/Package.php` (reads the package `CHANGELOG.md`) |

Examples and code samples are written in English in both locales, so the code is the same everywhere. The package's own strings (combobox placeholder, theme toggle, close/dismiss labels) follow the wiki locale.

### Wiki components

```blade
{{-- Live example with Preview/Code tabs; :files adds extra sources to the Code tab --}}
<x-docs.example name="button.variants" />
<x-docs.example name="button.loading" :files="['resources/views/components/demos/⚡loading.blade.php']" />

{{-- Highlighted code block with a copy button (lang: blade by default, php, js, css, json, bash) --}}
<x-docs.code lang="php" filename="config/nozenvui.php">return [...];</x-docs.code>

{{-- Props tables read from each component's @props block, with translated descriptions --}}
<x-docs.props :components="['modal', 'modal.panel']" />
```

Inside `<x-docs.code>`, wrap Blade samples in `@verbatim … @endverbatim`. Indentation is removed automatically. In page prose, escape Blade directives as `@@livewireStyles` and tags as `&lt;x-nozenv::button&gt;`.

## Adding content

**A page**

1. Add the page name to `Navigation::SECTIONS`. Component pages can list the components they cover: `'charts' => ['chart']`.
2. Add its title to `pages` in `lang/en/docs.php` and `lang/es/docs.php`.
3. Write `resources/views/docs/en/{section}/{page}.blade.php` and the `es` version.

**A component in the package.** The guard tests fail until it has a wiki page and every prop has an English and a Spanish description in `lang/{en,es}/props.php`, keyed by component and prop (`'modal/panel' => ['title' => '…']`).

**An example.** Create `resources/views/docs/examples/{group}/{name}.blade.php` with the smallest markup that shows the feature, and reference it as `name="group.name"`.

**A Livewire demo.** Create a single-file component in `resources/views/components/demos/`, render it from an example file (`<livewire:demos.name />`), pass its path in `:files` and test it in `tests/Feature/Docs/DemosTest.php`.

## Tests

```bash
php artisan test --compact
vendor/bin/pint --format agent app routes tests lang bootstrap/app.php
```

Besides page and demo tests, `tests/Feature/Docs/DocsGuardsTest.php` keeps the wiki in sync with the package:

- every package component has a page;
- every prop has a description in every locale;
- every page exists in every locale;
- every referenced example and demo source exists;
- `en` and `es` translation files have the same keys.

`DocsPagesTest` renders every page in both locales.

Run Pint on the paths above only: running it on `bootstrap/` rewrites generated cache files.
