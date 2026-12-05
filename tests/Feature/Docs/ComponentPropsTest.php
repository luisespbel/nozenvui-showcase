<?php

use App\Docs\ComponentProps;

test('reads props and defaults from the package component', function () {
    $props = collect(app(ComponentProps::class)->for('button'))->keyBy('name');

    expect($props->keys()->all())->toBe(['variant', 'size', 'type', 'spinner'])
        ->and($props['variant']['default'])->toBe("'default'")
        ->and($props['spinner']['default'])->toBe('false')
        ->and($props['spinner']['required'])->toBeFalse();
});

test('marks props without a default as required and kebab-cases attributes', function () {
    $userMenu = collect(app(ComponentProps::class)->for('user-menu'))->keyBy('name');
    $input = collect(app(ComponentProps::class)->for('input'))->keyBy('name');

    expect($userMenu['name']['required'])->toBeTrue()
        ->and($input['showError']['attribute'])->toBe('show-error');
});

test('resolves index components and components without props', function () {
    expect(app(ComponentProps::class)->for('modal'))->toHaveCount(1)
        ->and(app(ComponentProps::class)->for('card'))->toBe([])
        ->and(app(ComponentProps::class)->path('carousel'))->toBeNull();
});

test('descriptions follow the active locale', function () {
    app()->setLocale('es');

    $size = collect(app(ComponentProps::class)->for('icon'))->firstWhere('name', 'size');

    expect($size['description'])->toBe('Ancho y alto en px.');
});
