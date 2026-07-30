<?php

namespace App\Http\Controllers;

use App\Models\PageContent;
use App\Models\Product;

class ProductController extends Controller
{
    public function __invoke()
    {
        $page = PageContent::forPage('products');
        $products = Product::query()->active()->ordered()->get();
        $categories = $products->pluck('category')->filter()->unique()->values();

        return view('pages.products', compact('page', 'products', 'categories'));
    }
}
