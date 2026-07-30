<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageContentController extends Controller
{
    /**
     * Halaman statis yang bisa dikelola dari dashboard, di luar Insight/Blog.
     */
    private const MANAGED_PAGES = [
        'home' => 'Beranda',
        'company' => 'Perusahaan',
        'products' => 'Produk (pengantar halaman)',
        'technology' => 'Teknologi',
        'milkworks' => 'NIG Milkworks',
        'insight' => 'Insight (pengantar halaman)',
        'faq' => 'FAQ (pengantar halaman)',
        'contact' => 'Kontak',
    ];

    public function index(): View
    {
        $pages = collect(self::MANAGED_PAGES)->map(function ($label, $key) {
            return PageContent::forPage($key);
        });

        return view('admin.pages.index', ['pages' => $pages, 'labels' => self::MANAGED_PAGES]);
    }

    public function edit(string $pageKey): View
    {
        abort_unless(array_key_exists($pageKey, self::MANAGED_PAGES), 404);

        $page = PageContent::forPage($pageKey);
        $label = self::MANAGED_PAGES[$pageKey];

        return view('admin.pages.form', compact('page', 'pageKey', 'label'));
    }

    public function update(Request $request, string $pageKey): RedirectResponse
    {
        abort_unless(array_key_exists($pageKey, self::MANAGED_PAGES), 404);

        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:150'],
            'heading' => ['nullable', 'string', 'max:255'],
            'subheading' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:5000'],
            'cta_label' => ['nullable', 'string', 'max:100'],
            'cta_url' => ['nullable', 'string', 'max:255'],
        ]);

        $data['page_key'] = $pageKey;
        $data['label'] = self::MANAGED_PAGES[$pageKey];

        PageContent::query()->updateOrCreate(['page_key' => $pageKey], $data);

        return redirect()->route('admin.pages.index')->with('success', 'Konten halaman berhasil diperbarui.');
    }
}
