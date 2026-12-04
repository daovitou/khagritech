<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CropResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Crop;
use App\Models\MediaAsset;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductCatalogController extends Controller
{
    public function index(Request $request, string $locale): Response
    {
        $query = Product::query()
            ->active()
            ->with(['translations', 'category.translations', 'crops.translations', 'primaryImage']);

        $categoryFilter = $request->string('category')->trim()->toString();
        $cropFilter = $request->string('crop')->trim()->toString();
        $search = $request->string('search')->trim()->toString();
        $sort = $request->string('sort', 'row_no')->toString();

        if ($categoryFilter !== '') {
            $query->where(function (Builder $q) use ($categoryFilter): void {
                if (preg_match('/^[0-9a-fA-F-]{36}$/', $categoryFilter)) {
                    $q->where('category_id', $categoryFilter);
                } else {
                    $q->whereHas('category.translations', fn (Builder $t) => $t->where('slug', $categoryFilter));
                }
            });
        }

        if ($cropFilter !== '') {
            $query->whereHas('crops', function (Builder $q) use ($cropFilter): void {
                if (preg_match('/^[0-9a-fA-F-]{36}$/', $cropFilter)) {
                    $q->where('crops.id', $cropFilter);
                } else {
                    $q->whereHas('translations', fn (Builder $t) => $t->where('slug', $cropFilter));
                }
            });
        }

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('sku', $like)
                    ->orWhereLike('npk_formula', $like)
                    ->orWhereHas('translations', fn (Builder $t) => $t
                        ->whereLike('name', $like)
                        ->orWhereLike('short_description', $like));
            });
        }

        if ($sort === 'featured') {
            $query->orderByDesc('is_featured')->ordered();
        } elseif ($sort === 'newest') {
            $query->orderByDesc('published_at')->ordered();
        } else {
            $query->ordered();
        }

        $products = $query->paginate(9)->withQueryString();

        return Inertia::render('Public/Products/Index', [
            'products' => [
                'data' => ProductResource::collection($products->items())->resolve(),
                'links' => $products->linkCollection()->toArray(),
                'meta' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'total' => $products->total(),
                ],
            ],
            'categories' => CategoryResource::collection(Category::query()->active()->with('translations')->ordered()->get())->resolve(),
            'crops' => CropResource::collection(Crop::query()->active()->with('translations')->ordered()->get())->resolve(),
            'filters' => [
                'category' => $categoryFilter,
                'crop' => $cropFilter,
                'search' => $search,
                'sort' => $sort,
            ],
            'alternateUrls' => [
                'km' => route('public.products.index', ['locale' => 'km']),
                'en' => route('public.products.index', ['locale' => 'en']),
            ],
        ]);
    }

    public function show(string $locale, string $slug): Response
    {
        $product = Product::query()
            ->active()
            ->with(['translations', 'category.translations', 'crops.translations', 'primaryImage', 'brochureMedia'])
            ->where(function (Builder $q) use ($slug): void {
                if (preg_match('/^[0-9a-fA-F-]{36}$/', $slug)) {
                    $q->where('id', $slug);
                } else {
                    $q->whereHas('translations', fn (Builder $t) => $t->where('slug', $slug));
                }
            })
            ->firstOrFail();

        $galleryImages = [];
        if (is_array($product->gallery_image_ids) && $product->gallery_image_ids !== []) {
            $galleryImages = MediaAsset::query()
                ->whereIn('id', $product->gallery_image_ids)
                ->ordered()
                ->get()
                ->map(fn (MediaAsset $m): array => [
                    'id' => $m->id,
                    'url' => $m->url,
                    'alt' => $locale === 'km' ? ($m->alt_km ?: $m->original_name) : ($m->alt_en ?: $m->original_name),
                ])
                ->all();
        }

        $relatedProducts = Product::query()
            ->active()
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->with(['translations', 'category.translations', 'primaryImage'])
            ->ordered()
            ->limit(3)
            ->get();

        $kmSlug = (string) ($product->translated('slug', 'km') ?? $slug);
        $enSlug = (string) ($product->translated('slug', 'en') ?? $slug);

        return Inertia::render('Public/Products/Show', [
            'product' => (new ProductResource($product))->resolve(),
            'galleryImages' => $galleryImages,
            'relatedProducts' => ProductResource::collection($relatedProducts)->resolve(),
            'alternateUrls' => [
                'km' => route('public.products.show', ['locale' => 'km', 'slug' => $kmSlug]),
                'en' => route('public.products.show', ['locale' => 'en', 'slug' => $enSlug]),
            ],
        ]);
    }
}
