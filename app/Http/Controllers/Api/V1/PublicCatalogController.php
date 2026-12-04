<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\Concerns\ApiResponses;
use App\Http\Controllers\Controller;
use App\Http\Requests\PublicSite\StorePublicInquiryRequest;
use App\Http\Resources\CaseStudyResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CropResource;
use App\Http\Resources\DealerResource;
use App\Http\Resources\HeroSlideResource;
use App\Http\Resources\InquiryResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\SitePageResource;
use App\Http\Resources\SocialLinkResource;
use App\Http\Resources\SponsorResource;
use App\Models\CaseStudy;
use App\Models\Category;
use App\Models\Crop;
use App\Models\Dealer;
use App\Models\HeroSlide;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Product;
use App\Models\SitePage;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\Sponsor;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicCatalogController extends Controller
{
    use ApiResponses;

    public function __construct(private readonly ActivityLogger $logger) {}

    public function products(Request $request): JsonResponse
    {
        $query = Product::query()
            ->active()
            ->with(['translations', 'category.translations', 'crops.translations', 'primaryImage', 'brochureMedia']);

        if ($category = $request->string('category')->trim()->toString()) {
            $query->where(function (Builder $q) use ($category): void {
                if (preg_match('/^[0-9a-fA-F-]{36}$/', $category)) {
                    $q->where('category_id', $category);
                } else {
                    $q->whereHas('category.translations', fn (Builder $t) => $t->where('slug', $category));
                }
            });
        }

        if ($crop = $request->string('crop')->trim()->toString()) {
            $query->whereHas('crops', function (Builder $q) use ($crop): void {
                if (preg_match('/^[0-9a-fA-F-]{36}$/', $crop)) {
                    $q->where('crops.id', $crop);
                } else {
                    $q->whereHas('translations', fn (Builder $t) => $t->where('slug', $crop));
                }
            });
        }

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('sku', $like)
                    ->orWhereLike('npk_formula', $like)
                    ->orWhereHas('translations', fn (Builder $t) => $t
                        ->whereLike('name', $like)
                        ->orWhereLike('short_description', $like));
            });
        }

        $sort = $request->string('sort', 'row_no')->toString();
        if ($sort === 'featured') {
            $query->orderByDesc('is_featured')->ordered();
        } elseif ($sort === 'newest') {
            $query->orderByDesc('published_at')->ordered();
        } else {
            $query->ordered();
        }

        $perPage = min(max($request->integer('per_page', 12), 1), 50);

        return $this->paginatedResponse(
            $query->paginate($perPage),
            ProductResource::class,
        );
    }

    public function showProduct(string $identifier): JsonResponse
    {
        $product = Product::query()
            ->active()
            ->with(['translations', 'category.translations', 'crops.translations', 'primaryImage', 'brochureMedia'])
            ->where(function (Builder $q) use ($identifier): void {
                if (preg_match('/^[0-9a-fA-F-]{36}$/', $identifier)) {
                    $q->where('id', $identifier);
                } else {
                    $q->whereHas('translations', fn (Builder $t) => $t->where('slug', $identifier));
                }
            })
            ->firstOrFail();

        return $this->successResponse((new ProductResource($product))->resolve());
    }

    public function categories(Request $request): JsonResponse
    {
        $query = Category::query()
            ->active()
            ->with(['translations', 'image'])
            ->ordered();

        $perPage = min(max($request->integer('per_page', 30), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), CategoryResource::class);
    }

    public function showCategory(string $identifier): JsonResponse
    {
        $category = Category::query()
            ->active()
            ->with(['translations', 'image'])
            ->where(function (Builder $q) use ($identifier): void {
                if (preg_match('/^[0-9a-fA-F-]{36}$/', $identifier)) {
                    $q->where('id', $identifier);
                } else {
                    $q->whereHas('translations', fn (Builder $t) => $t->where('slug', $identifier));
                }
            })
            ->firstOrFail();

        return $this->successResponse((new CategoryResource($category))->resolve());
    }

    public function crops(Request $request): JsonResponse
    {
        $query = Crop::query()
            ->active()
            ->with(['translations', 'image'])
            ->ordered();

        $perPage = min(max($request->integer('per_page', 30), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), CropResource::class);
    }

    public function showCrop(string $identifier): JsonResponse
    {
        $crop = Crop::query()
            ->active()
            ->with(['translations', 'image'])
            ->where(function (Builder $q) use ($identifier): void {
                if (preg_match('/^[0-9a-fA-F-]{36}$/', $identifier)) {
                    $q->where('id', $identifier);
                } else {
                    $q->whereHas('translations', fn (Builder $t) => $t->where('slug', $identifier));
                }
            })
            ->firstOrFail();

        return $this->successResponse((new CropResource($crop))->resolve());
    }

    public function posts(Request $request): JsonResponse
    {
        $query = Post::query()
            ->published()
            ->with(['translations', 'category.translations', 'author', 'featuredImage'])
            ->ordered('published_at', 'desc');

        if ($type = $request->string('type')->trim()->toString()) {
            $query->where('post_type', $type);
        }

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->whereHas('translations', fn (Builder $t) => $t
                ->whereLike('title', $like)
                ->orWhereLike('excerpt', $like));
        }

        $perPage = min(max($request->integer('per_page', 12), 1), 50);

        return $this->paginatedResponse($query->paginate($perPage), PostResource::class);
    }

    public function showPost(string $identifier): JsonResponse
    {
        $post = Post::query()
            ->published()
            ->with(['translations', 'category.translations', 'author', 'featuredImage'])
            ->where(function (Builder $q) use ($identifier): void {
                if (preg_match('/^[0-9a-fA-F-]{36}$/', $identifier)) {
                    $q->where('id', $identifier);
                } else {
                    $q->whereHas('translations', fn (Builder $t) => $t->where('slug', $identifier));
                }
            })
            ->firstOrFail();

        return $this->successResponse((new PostResource($post))->resolve());
    }

    public function caseStudies(Request $request): JsonResponse
    {
        $query = CaseStudy::query()
            ->active()
            ->with(['translations', 'crop.translations', 'product.translations', 'featuredImage'])
            ->ordered('trial_date', 'desc');

        if ($province = $request->string('province')->trim()->toString()) {
            $query->where('province', $province);
        }

        $perPage = min(max($request->integer('per_page', 12), 1), 50);

        return $this->paginatedResponse($query->paginate($perPage), CaseStudyResource::class);
    }

    public function showCaseStudy(string $identifier): JsonResponse
    {
        $study = CaseStudy::query()
            ->active()
            ->with(['translations', 'crop.translations', 'product.translations', 'featuredImage'])
            ->where(function (Builder $q) use ($identifier): void {
                if (preg_match('/^[0-9a-fA-F-]{36}$/', $identifier)) {
                    $q->where('id', $identifier);
                } else {
                    $q->whereHas('translations', fn (Builder $t) => $t->where('slug', $identifier));
                }
            })
            ->firstOrFail();

        return $this->successResponse((new CaseStudyResource($study))->resolve());
    }

    public function dealers(Request $request): JsonResponse
    {
        $query = Dealer::query()
            ->active()
            ->with(['translations'])
            ->ordered();

        if ($province = $request->string('province')->trim()->toString()) {
            $query->where('province', $province);
        }

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('province', $like)
                    ->orWhereLike('district', $like)
                    ->orWhereLike('phone', $like)
                    ->orWhereHas('translations', fn (Builder $t) => $t
                        ->whereLike('name', $like)
                        ->orWhereLike('address', $like));
            });
        }

        $perPage = min(max($request->integer('per_page', 30), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), DealerResource::class);
    }

    public function storeInquiry(StorePublicInquiryRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $inquiry = Inquiry::query()->create([
            'row_no' => 0,
            'product_id' => $validated['product_id'] ?? null,
            'inquiry_type' => $validated['inquiry_type'],
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'company_or_farm' => $validated['company_or_farm'] ?? null,
            'province' => $validated['province'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'new',
            'locale' => $validated['locale'] ?? app()->getLocale(),
        ]);

        $this->logger->logModel('public-inquiry', $inquiry, [
            'inquiry_type' => $inquiry->inquiry_type,
        ]);

        return $this->successResponse(
            data: (new InquiryResource($inquiry->load('product.translations')))->resolve(),
            message: __('contact.success'),
            status: 201,
        );
    }

    public function showPage(string $key): JsonResponse
    {
        $page = SitePage::query()
            ->active()
            ->with(['translations'])
            ->where('page_key', $key)
            ->firstOrFail();

        return $this->successResponse((new SitePageResource($page))->resolve());
    }

    public function theme(): JsonResponse
    {
        return $this->successResponse(SiteSetting::themeColors());
    }

    public function slides(): JsonResponse
    {
        $slides = HeroSlide::query()
            ->active()
            ->with(['translations', 'image', 'product.translations', 'product.primaryImage'])
            ->ordered()
            ->get();

        return $this->successResponse(HeroSlideResource::collection($slides)->resolve());
    }

    public function sponsors(): JsonResponse
    {
        $sponsors = Sponsor::query()
            ->active()
            ->with(['logo'])
            ->ordered('name')
            ->get();

        return $this->successResponse(SponsorResource::collection($sponsors)->resolve());
    }

    public function displaySettings(): JsonResponse
    {
        return $this->successResponse(SiteSetting::displaySettings());
    }

    public function socialLinks(): JsonResponse
    {
        $links = SocialLink::query()
            ->active()
            ->with(['customIcon'])
            ->ordered('platform')
            ->get();

        return $this->successResponse(SocialLinkResource::collection($links)->resolve());
    }

    public function siteConfig(): JsonResponse
    {
        return $this->successResponse(SiteSetting::siteConfig());
    }
}
