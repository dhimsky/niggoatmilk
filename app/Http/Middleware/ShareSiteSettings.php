<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareSiteSettings
{
    /**
     * Share global site settings (nama perusahaan, kontak, dll) ke semua view
     * agar layout & partial (header/footer) selalu punya data terbaru dari dashboard.
     */
    public function handle(Request $request, Closure $next): Response
    {
        View::share('siteSettings', Setting::allSettings());

        return $next($request);
    }
}
