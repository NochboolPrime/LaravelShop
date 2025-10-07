<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Page;

class PageController extends Controller
{
    public function show(Page $page) {
        abort_unless($page->is_published, 404);
        return view('pages.show', compact('page'));
    }
}
