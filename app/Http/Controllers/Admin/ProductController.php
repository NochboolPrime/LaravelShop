<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductStoreRequest;
use App\Http\Requests\Admin\ProductUpdateRequest;
use App\Models\{Product, Category, Brand, ProductImage};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ProductController extends Controller
{
    public function index() {
        $products = Product::with(['category','brand'])->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create() {
        return view('admin.products.create', [
            'categories' => Category::all(),
            'brands' => Brand::all(),
        ]);
    }

    public function store(ProductStoreRequest $request) {
        $product = Product::create($request->validated());

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('products', 'public');

                // ресайз
                $image = Image::make(Storage::disk('public')->path($path))
                    ->fit(600, 600)
                    ->encode();
                $image->save();

                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'alt' => $product->name,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('status', 'Товар создан');
    }

    public function edit(Product $product) {
        return view('admin.products.edit', [
            'product' => $product->load('images'),
            'categories' => Category::all(),
            'brands' => Brand::all(),
        ]);
    }

    public function update(ProductUpdateRequest $request, Product $product) {
        $product->update($request->validated());

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('products', 'public');

                $image = Image::make(Storage::disk('public')->path($path))
                    ->fit(600, 600)
                    ->encode();
                $image->save();

                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'alt' => $product->name,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('status', 'Товар обновлён');
    }

    public function destroy(Product $product) {
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->path);
            $img->delete();
        }
        $product->delete();
        return back()->with('status', 'Товар удалён');
    }
}
