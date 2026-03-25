<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\Document;
use App\Models\Page;

class PageController extends Controller
{
    public function about()
    {
        $page = Page::published()->section('about')->first();
        return view('frontend.about', compact('page'));
    }

    public function quality()
    {
        $page = Page::published()->section('quality')->first();
        $certifications = Certification::active()->orderBy('order')->get();
        return view('frontend.quality', compact('page', 'certifications'));
    }

    public function training()
    {
        $page = Page::published()->section('training')->first();
        $documents = Document::published()->where('category_id', function ($q) {
            $q->select('id')->from('categories')->where('slug', 'capacitacion')->limit(1);
        })->latest('published_at')->get();
        return view('frontend.training', compact('page', 'documents'));
    }
}
