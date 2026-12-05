<?php

use App\Http\Controllers\DocsController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/docs');

Route::get('/docs/{page?}', DocsController::class)
    ->where('page', '[a-z0-9\-]+/[a-z0-9\-]+')
    ->name('docs.show');

Route::get('/locale/{locale}', function (string $locale) {
    session()->put('locale', $locale);

    return redirect()->back();
})->whereIn('locale', SetLocale::LOCALES)->name('locale.switch');
