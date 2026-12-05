<?php

namespace App\Http\Controllers;

use App\Docs\Navigation;
use Illuminate\Contracts\View\View;

class DocsController extends Controller
{
    public function __invoke(Navigation $navigation, ?string $page = null): View
    {
        $current = $page === null ? $navigation->first() : $navigation->find($page);

        abort_if($current === null, 404);

        return view('docs.page', [
            'page' => $current,
            'content' => $current->view(),
            'previous' => $navigation->previous($current),
            'next' => $navigation->next($current),
        ]);
    }
}
