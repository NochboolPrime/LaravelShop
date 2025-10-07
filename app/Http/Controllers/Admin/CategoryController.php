<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin.CategoryUpdateRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent')->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $parents = Category::all();
        return view('admin.categories.create', compact('parents'));
    }

    public function store(CategoryStoreRequest $request)
    {
        Category::create($request->validated());
        return redirect()->route('admin.categories.index')->with('status', 'Категория создана');
    }

    public function edit(Category $category)
    {
        $parents = Category::where('id', '!=', $category->id)->get();
        return view('admin.categories.edit', compact('category', 'parents'));
    }

    public function update(CategoryUpdateRequest $request, Category $category)
    {
        if ($request->parent_id && $request->parent_id == $category->id) {
            return back()->withErrors(['parent_id' => 'Категория не может быть родителем самой себя']);
        }
        $category->update($request->validated());
        return redirect()->route('admin.categories.index')->with('status', 'Категория обновлена');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('status', 'Категория удалена');
    }
}
