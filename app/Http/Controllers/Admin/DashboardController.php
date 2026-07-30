<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Product;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'posts' => Post::query()->count(),
            'published_posts' => Post::query()->published()->count(),
            'products' => Product::query()->count(),
            'faqs' => Faq::query()->count(),
            'contacts' => ContactMessage::query()->count(),
            'unread_contacts' => ContactMessage::query()->where('is_read', false)->count(),
        ];

        $recentContacts = ContactMessage::query()->latest()->take(5)->get();
        $recentPosts = Post::query()->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentContacts', 'recentPosts'));
    }
}
