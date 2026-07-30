<?php

namespace App\Http\Controllers;

use App\Models\PageContent;
use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $page = PageContent::forPage('insight');

        $posts = Post::query()
            ->published()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = Post::query()->published()->pluck('category')->filter()->unique()->values();

        return view('pages.blog-index', compact('page', 'posts', 'categories'));
    }

    public function show(Post $post)
    {
        abort_unless($post->is_published, 404);

        $related = Post::query()
            ->published()
            ->where('id', '!=', $post->id)
            ->when($post->category, fn ($q) => $q->where('category', $post->category))
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.blog-show', compact('post', 'related'));
    }
}
