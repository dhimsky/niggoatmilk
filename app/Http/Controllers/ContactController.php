<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\PageContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $page = PageContent::forPage('contact');

        return view('pages.contact', compact('page'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'product_interest' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Terima kasih. Permintaan konsultasi Anda sudah kami terima dan akan segera ditindaklanjuti oleh tim NIG.');
    }
}
