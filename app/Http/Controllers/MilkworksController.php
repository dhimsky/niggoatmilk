<?php

namespace App\Http\Controllers;

use App\Models\PageContent;

class MilkworksController extends Controller
{
    public function __invoke()
    {
        $page = PageContent::forPage('milkworks');

        return view('pages.milkworks', compact('page'));
    }
}
