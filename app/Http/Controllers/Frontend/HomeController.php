<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Certification;
use App\Models\GalleryItem;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::active()->position('home')->orderBy('order')->get();
        $featuredProducts = Product::published()->featured()->with('featuredImage', 'category')->orderBy('order')->take(6)->get();
        $featuredServices = Service::published()->featured()->with('featuredImage')->orderBy('order')->take(6)->get();
        $certifications = Certification::active()->orderBy('order')->take(4)->get();
        $latestPosts = Post::published()->with('featuredImage', 'category', 'user')->latest('published_at')->take(3)->get();
        $galleryItems = GalleryItem::active()->featured()->orderBy('order')->take(8)->get();

        return view('frontend.home', compact(
            'banners', 'featuredProducts', 'featuredServices',
            'certifications', 'latestPosts', 'galleryItems'
        ));
    }
}
