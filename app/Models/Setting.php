<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Default values used when a setting key has not been saved yet.
     */
    public static function defaults(): array
    {
        return [
            'company_name' => 'PT Nusatama Indolacto Gemilang',
            'brand_manufacturing' => 'NIG Dairy Manufacturing',
            'brand_milkworks' => 'NIG Milkworks',
            'tagline' => 'Dairy Technology & Manufacturing',
            'email' => 'partnership@nigdairy.com',
            'whatsapp' => '+62 823-2600-8700',
            'phone' => '+62 823-2600-8700',
            'address' => 'Jl. Kayen Raya, Tegalsari, Desa/Kelurahan Wedomartani, Kec. Ngemplak, Kab. Sleman, Provinsi Daerah Istimewa Yogyakarta, Kode Pos: 55584',
            'instagram_url' => '#',
            'linkedin_url' => '#',
            'facebook_url' => '#',
            'footer_note' => 'Corporate manufacturing brand untuk pengolahan susu kambing, pengembangan produk, dan kemitraan industri dairy.',
            'copyright_year' => date('Y'),
        ];
    }

    /**
     * Ambil semua settings sebagai array asosiatif key => value,
     * digabung dengan default supaya tidak pernah kosong.
     */
    public static function allSettings(): array
    {
        return Cache::remember('site_settings', 3600, function () {
            $saved = static::query()->pluck('value', 'key')->toArray();

            return array_merge(static::defaults(), $saved);
        });
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return static::allSettings()[$key] ?? $default;
    }

    public static function set(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('site_settings');
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('site_settings'));
        static::deleted(fn () => Cache::forget('site_settings'));
    }
}
