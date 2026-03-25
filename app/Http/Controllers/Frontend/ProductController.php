<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $categories = Category::active()->ofType('product')->orderBy('order')->get();
        $categorySlug = request('categoria');

        $query = Product::published()->with('featuredImage', 'category')->orderBy('order');

        if ($categorySlug) {
            $query->whereHas('category', fn($q) => $q->where('slug', $categorySlug));
        }

        $products = $query->paginate(12);
        $activeCategory = $categorySlug ? $categories->firstWhere('slug', $categorySlug) : null;

        return view('frontend.products.index', compact('products', 'categories', 'activeCategory'));
    }

    public function show(string $slug)
    {
        $product = Product::published()->where('slug', $slug)->with('featuredImage', 'gallery', 'category')->firstOrFail();
        $related = Product::published()->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->with('featuredImage')
            ->orderBy('order')
            ->take(4)
            ->get();

        return view('frontend.products.show', compact('product', 'related'));
    }
}
