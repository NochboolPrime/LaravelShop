<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageStoreRequest;
use App\Http\Requests\Admin\PageUpdateRequest;
use App\Models\Page;

class PageAdminController extends Controller
{
    public function index() {
        $pages = Page::paginate(20);
        return view('admin.pages.index', compact('pages'));
    }

    public function create() {
        return view('admin.pages.create');
    }

    public function store(PageStoreRequest $request) {
        Page::create($request->validated());
        return redirect()->route('admin.pages.index')->with('status', 'Страница создана');
    }

    public function edit(Page $page) {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(PageUpdateRequest $request, Page $page) {
        $page->update($request->validated());
        return redirect()->route('admin.pages.index')->with('status', 'Страница обновлена');
    }

    public function destroy(Page $page) {
        $page->delete();
        return back()->with('status', 'Страница удалена');
    }
}
