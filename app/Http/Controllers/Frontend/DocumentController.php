<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;

class DocumentController extends Controller
{
    public function index()
    {
        $categories = Category::active()->ofType('document')->orderBy('name')->get();
        $categorySlug = request('categoria');

        $query = Document::published()->with('featuredImage', 'category', 'user')->latest('published_at');

        if ($categorySlug) {
            $query->whereHas('category', fn($q) => $q->where('slug', $categorySlug));
        }

        $documents = $query->paginate(12);
        $activeCategory = $categorySlug ? $categories->firstWhere('slug', $categorySlug) : null;

        return view('frontend.documents.index', compact('documents', 'categories', 'activeCategory'));
    }

    public function show(string $slug)
    {
        $document = Document::published()->where('slug', $slug)->with('featuredImage', 'category', 'user')->firstOrFail();
        $related = Document::published()->where('id', '!=', $document->id)
            ->with('featuredImage')->latest('published_at')->take(4)->get();

        return view('frontend.documents.show', compact('document', 'related'));
    }
}
