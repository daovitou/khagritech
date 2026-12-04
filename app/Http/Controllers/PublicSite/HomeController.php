<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Resources\CaseStudyResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CropResource;
use App\Http\Resources\HeroSlideResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\SponsorResource;
use App\Models\CaseStudy;
use App\Models\Category;
use App\Models\Crop;
use App\Models\Dealer;
use App\Models\HeroSlide;
use App\Models\Post;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\Sponsor;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(string $locale): Response
    {
        $display = SiteSetting::displaySettings();

        $featuredProducts = Product::query()
            ->active()
            ->with(['translations', 'category.translations', 'crops.translations', 'primaryImage'])
            ->orderByDesc('is_featured')
            ->ordered()
            ->limit((int) $display['home_featured_products_limit'])
            ->get();

        $categories = Category::query()
            ->active()
            ->with(['translations', 'image'])
            ->ordered()
            ->limit(4)
            ->get();

        $crops = Crop::query()
            ->active()
            ->with(['translations', 'image'])
            ->ordered()
            ->limit(5)
            ->get();

        $latestPosts = Post::query()
            ->published()
            ->with(['translations', 'category.translations', 'featuredImage'])
            ->ordered('published_at', 'desc')
            ->limit((int) $display['home_latest_posts_limit'])
            ->get();

        $caseStudies = CaseStudy::query()
            ->active()
            ->with(['translations', 'crop.translations', 'product.translations', 'featuredImage'])
            ->orderByDesc('is_featured')
            ->ordered('trial_date', 'desc')
            ->limit((int) $display['home_case_studies_limit'])
            ->get();

        $heroSlides = HeroSlide::query()
            ->active()
            ->with(['translations', 'image', 'product.translations', 'product.primaryImage'])
            ->ordered()
            ->limit((int) $display['hero_max_slides'])
            ->get();

        $sponsors = Sponsor::query()
            ->active()
            ->with(['logo'])
            ->ordered('name')
            ->limit((int) $display['sponsors_max_items'])
            ->get();

        return Inertia::render('Public/Home', [
            'displaySettings' => $display,
            'heroSlides' => HeroSlideResource::collection($heroSlides)->resolve(),
            'sponsors' => SponsorResource::collection($sponsors)->resolve(),
            'featuredProducts' => ProductResource::collection($featuredProducts)->resolve(),
            'categories' => CategoryResource::collection($categories)->resolve(),
            'crops' => CropResource::collection($crops)->resolve(),
            'latestPosts' => PostResource::collection($latestPosts)->resolve(),
            'caseStudies' => CaseStudyResource::collection($caseStudies)->resolve(),
            'stats' => [
                'provinces' => 25,
                'dealers' => max(Dealer::query()->active()->count(), 48),
                'trials' => max(CaseStudy::query()->active()->count() * 40, 120),
                'yieldBoost' => '+27%',
            ],
            'alternateUrls' => [
                'km' => route('public.home', ['locale' => 'km']),
                'en' => route('public.home', ['locale' => 'en']),
            ],
        ]);
    }
}
