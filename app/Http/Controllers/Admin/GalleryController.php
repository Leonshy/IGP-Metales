<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $items = GalleryItem::with('media')->orderBy('order')->paginate(24);
        return view('admin.gallery.index', compact('items'));
    }

    public function create()
    {
        return view('admin.gallery.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'media_id' => 'nullable|exists:media,id',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:image,video',
            'video_url' => 'nullable|url|max:500',
            'thumbnail' => 'nullable|string|max:500',
            'order' => 'nullable|integer',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);
        GalleryItem::create($data);
        return redirect()->route('admin.gallery.index')->with('success', 'Elemento de galería creado.');
    }

    public function edit(GalleryItem $gallery)
    {
        return view('admin.gallery.form', ['item' => $gallery]);
    }

    public function update(Request $request, GalleryItem $gallery)
    {
        $data = $request->validate([
            'media_id' => 'nullable|exists:media,id',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:image,video',
            'video_url' => 'nullable|url|max:500',
            'order' => 'nullable|integer',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);
        $gallery->update($data);
        return redirect()->route('admin.gallery.index')->with('success', 'Elemento actualizado.');
    }

    public function destroy(GalleryItem $gallery)
    {
        $gallery->delete();
        return redirect()->route('admin.gallery.index')->with('success', 'Elemento eliminado.');
    }
}
