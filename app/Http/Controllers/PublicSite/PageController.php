<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Resources\SitePageResource;
use App\Models\Dealer;
use App\Models\Product;
use App\Models\SitePage;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function about(string $locale): Response
    {
        $page = SitePage::query()
            ->active()
            ->with('translations')
            ->where('page_key', 'about')
            ->first();

        return Inertia::render('Public/About', [
            'page' => $page ? (new SitePageResource($page))->resolve() : null,
            'metrics' => [
                'products' => Product::query()->active()->count(),
                'dealers' => Dealer::query()->active()->count(),
            ],
            'alternateUrls' => [
                'km' => route('public.about', ['locale' => 'km']),
                'en' => route('public.about', ['locale' => 'en']),
            ],
        ]);
    }

    public function privacy(string $locale): Response
    {
        $page = SitePage::query()
            ->active()
            ->with('translations')
            ->where('page_key', 'privacy')
            ->first();

        return Inertia::render('Public/Privacy', [
            'page' => $page ? (new SitePageResource($page))->resolve() : null,
            'alternateUrls' => [
                'km' => route('public.privacy', ['locale' => 'km']),
                'en' => route('public.privacy', ['locale' => 'en']),
            ],
        ]);
    }

    public function terms(string $locale): Response
    {
        $page = SitePage::query()
            ->active()
            ->with('translations')
            ->where('page_key', 'terms')
            ->first();

        return Inertia::render('Public/Terms', [
            'page' => $page ? (new SitePageResource($page))->resolve() : null,
            'alternateUrls' => [
                'km' => route('public.terms', ['locale' => 'km']),
                'en' => route('public.terms', ['locale' => 'en']),
            ],
        ]);
    }
}
