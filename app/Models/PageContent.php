<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PageContent extends Model
{
    protected $fillable = [
        'page_key',
        'label',
        'eyebrow',
        'heading',
        'subheading',
        'body',
        'cta_label',
        'cta_url',
    ];

    /**
     * Ambil konten halaman berdasarkan key, di-cache supaya ringan.
     * Jika belum ada baris di DB, kembalikan objek kosong (bukan null)
     * supaya blade tetap aman dipanggil ->heading dsb.
     */
    public static function forPage(string $pageKey): self
    {
        $all = Cache::remember('page_contents', 3600, function () {
            return static::query()->get()->keyBy('page_key');
        });

        return $all->get($pageKey) ?? new static(['page_key' => $pageKey]);
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('page_contents'));
        static::deleted(fn () => Cache::forget('page_contents'));
    }
}
