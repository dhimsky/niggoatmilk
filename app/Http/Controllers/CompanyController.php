<?php

namespace App\Http\Controllers;

use App\Models\PageContent;

class CompanyController extends Controller
{
    public function __invoke()
    {
        $page = PageContent::forPage('company');

        return view('pages.company', compact('page'));
    }
}
