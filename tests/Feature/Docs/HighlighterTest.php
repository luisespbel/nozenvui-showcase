<?php

use App\Docs\Highlighter;

test('dedent removes shared indentation and surrounding blank lines', function () {
    $code = "    \n        <div>\n            <span>Hi</span>\n        </div>\n    ";

    expect(Highlighter::dedent($code))->toBe("<div>\n    <span>Hi</span>\n</div>");
});

test('dedent restores slots whose first line was trimmed by Blade', function () {
    $slot = "\"repositories\": [\n        {\n            \"type\": \"vcs\"\n        }\n    ]";

    expect(Highlighter::dedent($slot))->toBe("\"repositories\": [\n    {\n        \"type\": \"vcs\"\n    }\n]");
});

test('dedent keeps files whose later lines are relative to the first', function () {
    $file = "<div>\n    <span>Hi</span>\n</div>\n";

    expect(Highlighter::dedent($file))->toBe("<div>\n    <span>Hi</span>\n</div>");
});

test('highlights blade with both themes', function () {
    $html = app(Highlighter::class)->highlight('<x-nozenv::button>Save</x-nozenv::button>');

    expect($html)
        ->toContain('class="phiki language-blade')
        ->toContain('--phiki-dark-color')
        ->toContain('x-nozenv::button');
});

test('maps short language names and falls back to plain text', function () {
    expect(app(Highlighter::class)->highlight('composer install', 'bash'))->toContain('language-shellscript')
        ->and(app(Highlighter::class)->highlight('hello', 'klingon'))->not->toContain('language-')->toContain('hello');
});
