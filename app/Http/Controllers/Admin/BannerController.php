<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::with('media')->orderBy('position')->orderBy('order')->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cta_text' => 'nullable|string|max:100',
            'cta_url'  => 'nullable|string|max:255',
            'position' => 'required|string|max:50',
            'order'    => 'nullable|integer|min:0',
            'media_id' => 'nullable|exists:media,id',
        ]);

        Banner::create([
            'title'       => $request->title,
            'subtitle'    => $request->subtitle,
            'description' => $request->description,
            'cta_text'    => $request->cta_text,
            'cta_url'     => $request->cta_url,
            'position'    => $request->position,
            'order'       => $request->order ?? 0,
            'media_id'    => $request->media_id ?: null,
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Banner creado correctamente.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cta_text' => 'nullable|string|max:100',
            'cta_url'  => 'nullable|string|max:255',
            'position' => 'required|string|max:50',
            'order'    => 'nullable|integer|min:0',
            'media_id' => 'nullable|exists:media,id',
        ]);

        $banner->update([
            'title'       => $request->title,
            'subtitle'    => $request->subtitle,
            'description' => $request->description,
            'cta_text'    => $request->cta_text,
            'cta_url'     => $request->cta_url,
            'position'    => $request->position,
            'order'       => $request->order ?? 0,
            'media_id'    => $request->media_id ?: null,
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Banner actualizado correctamente.');
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();
        return back()->with('success', 'Banner eliminado.');
    }
}
