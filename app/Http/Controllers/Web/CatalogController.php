<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->where('is_active', true);

        if ($request->filled('min_price')) $query->where('price', '>=', $request->get('min_price'));
        if ($request->filled('max_price')) $query->where('price', '<=', $request->get('max_price'));
        if ($request->boolean('is_new')) $query->where('is_new', true);
        if ($request->boolean('is_bestseller')) $query->where('is_bestseller', true);
        if ($request->boolean('is_sale')) $query->where('is_sale', true);

        $products = $query->with(['brand','category','images'])->paginate(12);

        $popularBrands = Brand::where('is_popular', true)->limit(10)->get();
        $categoriesTree = Category::whereNull('parent_id')->with('children')->get();

        return view('catalog.index', compact('products', 'popularBrands', 'categoriesTree'));
    }

    public function show(Product $product)
    {
        $product->load(['brand','category','images']);
        return view('catalog.show', compact('product'));
    }

    public function byCategory(Category $category)
    {
        $products = $category->products()->where('is_active', true)->paginate(12);
        return view('catalog.index', [
            'products' => $products,
            'popularBrands' => Brand::where('is_popular', true)->limit(10)->get(),
            'categoriesTree' => Category::whereNull('parent_id')->with('children')->get(),
        ]);
    }

    public function byBrand(Brand $brand)
    {
        $products = $brand->products()->where('is_active', true)->paginate(12);
        return view('catalog.index', [
            'products' => $products,
            'popularBrands' => Brand::where('is_popular', true)->limit(10)->get(),
            'categoriesTree' => Category::whereNull('parent_id')->with('children')->get(),
        ]);
    }
}
