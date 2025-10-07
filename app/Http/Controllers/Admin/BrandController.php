<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BrandStoreRequest;
use App\Http\Requests\Admin\BrandUpdateRequest;
use App\Models\Brand;

class BrandController extends Controller
{
    public function index() {
        $brands = Brand::paginate(20);
        return view('admin.brands.index', compact('brands'));
    }

    public function create() {
        return view('admin.brands.create');
    }

    public function store(BrandStoreRequest $request) {
        Brand::create($request->validated());
        return redirect()->route('admin.brands.index')->with('status', 'Бренд создан');
    }

    public function edit(Brand $brand) {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(BrandUpdateRequest $request, Brand $brand) {
        $brand->update($request->validated());
        return redirect()->route('admin.brands.index')->with('status', 'Бренд обновлён');
    }

    public function destroy(Brand $brand) {
        $brand->delete();
        return back()->with('status', 'Бренд удалён');
    }
}
