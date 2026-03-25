<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('category', 'featuredImage', 'user')->latest()->paginate(20);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::active()->ofType('news')->orderBy('name')->get();
        return view('admin.posts.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePost($request);
        $data['user_id'] = auth()->id();
        $data['slug'] = $this->uniqueSlug($request->slug ?: $request->title);
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        Post::create($data);
        return redirect()->route('admin.posts.index')->with('success', 'Novedad creada correctamente.');
    }

    public function edit(Post $post)
    {
        $categories = Category::active()->ofType('news')->orderBy('name')->get();
        return view('admin.posts.form', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $this->validatePost($request, $post->id);
        if ($request->filled('slug') && $request->slug !== $post->slug) {
            $data['slug'] = $this->uniqueSlug($request->slug, $post->id);
        }
        if ($data['status'] === 'published' && empty($post->published_at)) {
            $data['published_at'] = now();
        }
        $post->update($data);
        return redirect()->route('admin.posts.index')->with('success', 'Novedad actualizada correctamente.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Novedad eliminada.');
    }

    private function validatePost(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'excerpt' => 'nullable|string|max:500',
            'category_id' => 'nullable|exists:categories,id',
            'media_id' => 'nullable|exists:media,id',
            'status' => 'required|in:published,draft',
            'is_featured' => 'nullable|boolean',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
            'og_image' => 'nullable|string|max:500',
            'no_index' => 'nullable|boolean',
        ]);
    }

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base);
        $original = $slug;
        $count = 1;
        while (Post::where('slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $original . '-' . $count++;
        }
        return $slug;
    }
}
