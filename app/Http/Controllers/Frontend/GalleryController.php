<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;

class GalleryController extends Controller
{
    public function index()
    {
        $type = request('tipo', 'all');

        $query = GalleryItem::active()->with('media')->orderBy('order');

        if ($type !== 'all') {
            $query->where('type', $type);
        }

        $items = $query->paginate(16);
        return view('frontend.gallery', compact('items', 'type'));
    }
}
