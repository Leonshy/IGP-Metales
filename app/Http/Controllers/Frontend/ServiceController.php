<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::published()->with('featuredImage')->orderBy('order')->get();
        return view('frontend.services.index', compact('services'));
    }

    public function show(string $slug)
    {
        $service = Service::published()->where('slug', $slug)->with('featuredImage', 'gallery')->firstOrFail();
        $related = Service::published()->where('id', '!=', $service->id)
            ->with('featuredImage')->orderBy('order')->take(4)->get();
        return view('frontend.services.show', compact('service', 'related'));
    }
}
