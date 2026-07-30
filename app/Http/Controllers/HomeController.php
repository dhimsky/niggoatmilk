<?php

namespace App\Http\Controllers;

use App\Models\PageContent;
use App\Models\Post;
use App\Models\Product;

class HomeController extends Controller
{
    public function __invoke()
    {
        $page = PageContent::forPage('home');

        $highlightProducts = Product::query()->active()->ordered()->take(3)->get();
        $latestPosts = Post::query()->published()->latest('published_at')->take(3)->get();
        $products = Product::query()->active()->ordered()->get();
        $categories = $products->pluck('category')->filter()->unique()->values();

        return view('pages.home', compact('page', 'highlightProducts', 'latestPosts', 'products', 'categories'));
    }
}
