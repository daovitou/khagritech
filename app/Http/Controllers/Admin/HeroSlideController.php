<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\HeroSlide\BulkDeleteHeroSlideRequest;
use App\Http\Requests\Admin\HeroSlide\BulkDestroyHeroSlideRequest;
use App\Http\Requests\Admin\HeroSlide\DeleteHeroSlideRequest;
use App\Http\Requests\Admin\HeroSlide\DestroyHeroSlideRequest;
use App\Http\Requests\Admin\HeroSlide\ReorderHeroSlideRequest;
use App\Http\Requests\Admin\HeroSlide\RestoreHeroSlideRequest;
use App\Http\Requests\Admin\HeroSlide\StoreHeroSlideRequest;
use App\Http\Requests\Admin\HeroSlide\UpdateHeroSlideRequest;
use App\Http\Resources\HeroSlideResource;
use App\Http\Resources\MediaAssetResource;
use App\Http\Resources\ProductResource;
use App\Models\HeroSlide;
use App\Models\MediaAsset;
use App\Models\Product;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class HeroSlideController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->authorizeView($request, HeroSlide::class);

        $query = $this->applyTrashedFilter(
            HeroSlide::query()->with(['translations', 'image', 'product.translations', 'product.primaryImage']),
            $request,
        );
        $this->applySort($query, $request, ['row_no', 'slide_type', 'is_active']);

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->whereHas('translations', fn (Builder $t) => $t
                ->whereLike('title', $like)
                ->orWhereLike('badge', $like));
        }

        return Inertia::render('Admin/Slides/Index', [
            'slides' => $this->paginatedPayload($query->paginate(12)->withQueryString(), HeroSlideResource::class),
            'filters' => [
                'search' => $search,
                'trashed' => $request->string('trashed', 'without')->toString(),
                'sort' => $request->string('sort')->toString(),
                'dir' => $request->string('dir')->toString(),
            ],
            'trashedCount' => HeroSlide::onlyTrashed()->count(),
        ]);
    }

    public function create(Request $request): Response
    {
        abort_unless($request->user()?->can('create', HeroSlide::class) ?? false, 403);

        return Inertia::render('Admin/Slides/Form', [
            'slide' => null,
            'products' => ProductResource::collection(Product::query()->active()->with(['translations', 'primaryImage'])->ordered()->get())->resolve(),
            'mediaAssets' => MediaAssetResource::collection(MediaAsset::query()->ordered()->limit(60)->get())->resolve(),
        ]);
    }

    public function store(StoreHeroSlideRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $logger): void {
            $imageId = $validated['image_id'] ?? null;
            if ($request->hasFile('image')) {
                $asset = $this->lifecycle->storeUploadedMedia(
                    file: $request->file('image'),
                    collection: 'slides',
                    uploadedBy: $request->user()?->id,
                    altEn: $validated['translations']['en']['title'] ?? null,
                    altKm: $validated['translations']['km']['title'] ?? null,
                );
                $imageId = $asset->id;
            }

            $slide = HeroSlide::query()->create([
                'row_no' => $validated['row_no'],
                'slide_type' => $validated['slide_type'],
                'image_id' => $imageId,
                'product_id' => $validated['product_id'] ?? null,
                'cta_url' => $validated['cta_url'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($slide, $validated['translations']);
            $logger->logModel('create', $slide);
        });

        return redirect()->route('admin.slides.index')->with('success', 'Slide created successfully.');
    }

    public function edit(Request $request, string $id): Response
    {
        $slide = HeroSlide::withTrashed()
            ->with(['translations', 'image', 'product.translations', 'product.primaryImage'])
            ->findOrFail($id);

        abort_unless($request->user()?->can('update', $slide) ?? false, 403);

        return Inertia::render('Admin/Slides/Form', [
            'slide' => (new HeroSlideResource($slide))->resolve(),
            'products' => ProductResource::collection(Product::query()->active()->with(['translations', 'primaryImage'])->ordered()->get())->resolve(),
            'mediaAssets' => MediaAssetResource::collection(MediaAsset::query()->ordered()->limit(60)->get())->resolve(),
        ]);
    }

    public function update(UpdateHeroSlideRequest $request, string $id, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();
        $slide = HeroSlide::withTrashed()->findOrFail($id);

        DB::transaction(function () use ($request, $slide, $validated, $logger): void {
            $imageId = $validated['image_id'] ?? null;
            if ($request->hasFile('image')) {
                $asset = $this->lifecycle->storeUploadedMedia(
                    file: $request->file('image'),
                    collection: 'slides',
                    uploadedBy: $request->user()?->id,
                    altEn: $validated['translations']['en']['title'] ?? null,
                    altKm: $validated['translations']['km']['title'] ?? null,
                );
                $imageId = $asset->id;
            }

            $slide->update([
                'row_no' => $validated['row_no'],
                'slide_type' => $validated['slide_type'],
                'image_id' => $imageId,
                'product_id' => $validated['product_id'] ?? null,
                'cta_url' => $validated['cta_url'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($slide, $validated['translations']);
            $logger->logModel('update', $slide);
        });

        return redirect()->route('admin.slides.index')->with('success', 'Slide updated successfully.');
    }

    public function delete(DeleteHeroSlideRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->softDelete(HeroSlide::query()->findOrFail($id));

        return back()->with('success', 'Slide moved to Trash.');
    }

    public function restore(RestoreHeroSlideRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->restore(HeroSlide::onlyTrashed()->findOrFail($id));

        return back()->with('success', 'Slide restored.');
    }

    public function destroy(DestroyHeroSlideRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->forceDestroy(HeroSlide::withTrashed()->findOrFail($id));

        return back()->with('success', 'Slide permanently deleted.');
    }

    public function bulkDelete(BulkDeleteHeroSlideRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkSoftDelete(HeroSlide::class, $ids);

        return back()->with('success', 'Selected slides moved to Trash.');
    }

    public function bulkDestroy(BulkDestroyHeroSlideRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkForceDestroy(HeroSlide::class, $ids);

        return back()->with('success', 'Selected slides permanently deleted.');
    }

    public function reorder(ReorderHeroSlideRequest $request): RedirectResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(HeroSlide::class, $items);

        return back()->with('success', 'Slide order updated.');
    }
}
