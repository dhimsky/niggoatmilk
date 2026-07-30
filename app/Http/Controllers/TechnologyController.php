<?php

namespace App\Http\Controllers;

use App\Models\PageContent;

class TechnologyController extends Controller
{
    public function __invoke()
    {
        $page = PageContent::forPage('technology');

        return view('pages.technology', compact('page'));
    }
}
