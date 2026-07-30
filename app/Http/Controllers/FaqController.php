<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\PageContent;

class FaqController extends Controller
{
    public function __invoke()
    {
        $page = PageContent::forPage('faq');
        $faqs = Faq::query()->active()->ordered()->get();

        return view('pages.faq', compact('page', 'faqs'));
    }
}
