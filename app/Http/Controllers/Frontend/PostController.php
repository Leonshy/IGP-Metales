<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $categories = Category::active()->ofType('news')->orderBy('name')->get();
        $categorySlug = request('categoria');

        $query = Post::published()->with('featuredImage', 'category', 'user')->latest('published_at');

        if ($categorySlug) {
            $query->whereHas('category', fn($q) => $q->where('slug', $categorySlug));
        }

        $posts = $query->paginate(9);
        $featured = Post::published()->featured()->with('featuredImage', 'category')->latest('published_at')->first();
        $activeCategory = $categorySlug ? $categories->firstWhere('slug', $categorySlug) : null;

        return view('frontend.posts.index', compact('posts', 'categories', 'featured', 'activeCategory'));
    }

    public function show(string $slug)
    {
        $post = Post::published()->where('slug', $slug)->with('featuredImage', 'category', 'user')->firstOrFail();
        $related = Post::published()->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->with('featuredImage')->latest('published_at')->take(3)->get();

        return view('frontend.posts.show', compact('post', 'related'));
    }
}
