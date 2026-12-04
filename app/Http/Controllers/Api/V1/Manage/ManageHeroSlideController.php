<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\HeroSlide\BulkDeleteHeroSlideRequest;
use App\Http\Requests\Admin\HeroSlide\BulkDestroyHeroSlideRequest;
use App\Http\Requests\Admin\HeroSlide\DeleteHeroSlideRequest;
use App\Http\Requests\Admin\HeroSlide\DestroyHeroSlideRequest;
use App\Http\Requests\Admin\HeroSlide\ReorderHeroSlideRequest;
use App\Http\Requests\Admin\HeroSlide\RestoreHeroSlideRequest;
use App\Http\Requests\Admin\HeroSlide\StoreHeroSlideRequest;
use App\Http\Requests\Admin\HeroSlide\UpdateHeroSlideRequest;
use App\Http\Resources\HeroSlideResource;
use App\Models\HeroSlide;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManageHeroSlideController extends BaseManageApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeView($request, HeroSlide::class);

        $query = $this->applyTrashedFilter(
            HeroSlide::query()->with(['translations', 'image', 'product.translations', 'product.primaryImage']),
            $request,
        )->ordered();

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->whereHas('translations', fn (Builder $t) => $t
                ->whereLike('title', $like)
                ->orWhereLike('badge', $like));
        }

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), HeroSlideResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorizeView($request, HeroSlide::class);

        $slide = HeroSlide::withTrashed()
            ->with(['translations', 'image', 'product.translations', 'product.primaryImage'])
            ->findOrFail($id);

        return $this->successResponse((new HeroSlideResource($slide))->resolve());
    }

    public function store(StoreHeroSlideRequest $request, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();

        $slide = DB::transaction(function () use ($request, $validated, $logger): HeroSlide {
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

            return $slide->load(['translations', 'image', 'product.translations', 'product.primaryImage']);
        });

        return $this->successResponse((new HeroSlideResource($slide))->resolve(), 'Slide created.', 201);
    }

    public function update(UpdateHeroSlideRequest $request, string $id, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();
        $slide = HeroSlide::withTrashed()->findOrFail($id);

        $updated = DB::transaction(function () use ($request, $slide, $validated, $logger): HeroSlide {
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

            return $slide->load(['translations', 'image', 'product.translations', 'product.primaryImage']);
        });

        return $this->successResponse((new HeroSlideResource($updated))->resolve(), 'Slide updated.');
    }

    public function delete(DeleteHeroSlideRequest $request, string $id): JsonResponse
    {
        $slide = HeroSlide::query()->findOrFail($id);
        $this->lifecycle->softDelete($slide);

        return $this->successResponse(message: 'Slide moved to trash.');
    }

    public function restore(RestoreHeroSlideRequest $request, string $id): JsonResponse
    {
        $slide = HeroSlide::onlyTrashed()->findOrFail($id);
        $this->lifecycle->restore($slide);

        return $this->successResponse((new HeroSlideResource($slide->load(['translations'])))->resolve(), 'Slide restored.');
    }

    public function destroy(DestroyHeroSlideRequest $request, string $id): JsonResponse
    {
        $slide = HeroSlide::withTrashed()->findOrFail($id);
        $this->lifecycle->forceDestroy($slide);

        return $this->successResponse(message: 'Slide permanently deleted.');
    }

    public function bulkDelete(BulkDeleteHeroSlideRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkSoftDelete(HeroSlide::class, $ids);

        return $this->successResponse(['count' => $count], 'Slides moved to trash.');
    }

    public function bulkDestroy(BulkDestroyHeroSlideRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkForceDestroy(HeroSlide::class, $ids);

        return $this->successResponse(['count' => $count], 'Slides permanently deleted.');
    }

    public function reorder(ReorderHeroSlideRequest $request): JsonResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(HeroSlide::class, $items);

        return $this->successResponse(message: 'Slides reordered.');
    }
}
