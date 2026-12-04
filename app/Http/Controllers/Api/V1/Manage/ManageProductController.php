<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\Product\BulkDeleteProductRequest;
use App\Http\Requests\Admin\Product\BulkDestroyProductRequest;
use App\Http\Requests\Admin\Product\DeleteProductRequest;
use App\Http\Requests\Admin\Product\DestroyProductRequest;
use App\Http\Requests\Admin\Product\ReorderProductRequest;
use App\Http\Requests\Admin\Product\RestoreProductRequest;
use App\Http\Requests\Admin\Product\StoreProductRequest;
use App\Http\Requests\Admin\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManageProductController extends BaseManageApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeView($request, Product::class);

        $query = $this->applyTrashedFilter(
            Product::query()->with(['translations', 'category.translations', 'crops.translations', 'primaryImage', 'brochureMedia']),
            $request,
        )->ordered();

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('sku', $like)
                    ->orWhereLike('npk_formula', $like)
                    ->orWhereHas('translations', fn (Builder $t) => $t->whereLike('name', $like));
            });
        }

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), ProductResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorizeView($request, Product::class);

        $product = Product::withTrashed()
            ->with(['translations', 'category.translations', 'crops.translations', 'primaryImage', 'brochureMedia'])
            ->findOrFail($id);

        return $this->successResponse((new ProductResource($product))->resolve());
    }

    public function store(StoreProductRequest $request, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();

        $product = DB::transaction(function () use ($request, $validated, $logger): Product {
            $primaryImageId = $validated['primary_image_id'] ?? null;
            if ($request->hasFile('thumbnail')) {
                $asset = $this->lifecycle->storeUploadedMedia(
                    file: $request->file('thumbnail'),
                    collection: 'products',
                    uploadedBy: $request->user()?->id,
                    altEn: $validated['translations']['en']['name'] ?? null,
                    altKm: $validated['translations']['km']['name'] ?? null,
                );
                $primaryImageId = $asset->id;
            }

            $product = Product::query()->create([
                'row_no' => $validated['row_no'],
                'category_id' => $validated['category_id'],
                'sku' => $validated['sku'],
                'npk_formula' => $validated['npk_formula'] ?? null,
                'formulation_type' => $validated['formulation_type'],
                'packaging_variants' => $validated['packaging_variants'] ?? [],
                'nutrients' => $validated['nutrients'] ?? [],
                'application_schedules' => $validated['application_schedules'] ?? [],
                'primary_image_id' => $primaryImageId,
                'gallery_image_ids' => $validated['gallery_image_ids'] ?? [],
                'brochure_media_id' => $validated['brochure_media_id'] ?? null,
                'is_featured' => $validated['is_featured'],
                'is_active' => $validated['is_active'],
                'published_at' => $validated['published_at'] ?? now(),
            ]);

            $product->crops()->sync($validated['crop_ids'] ?? []);
            $this->lifecycle->syncTranslations($product, $validated['translations']);
            $logger->logModel('create', $product, ['sku' => $product->sku]);

            return $product->load(['translations', 'category.translations', 'crops.translations', 'primaryImage', 'brochureMedia']);
        });

        return $this->successResponse((new ProductResource($product))->resolve(), 'Product created.', 201);
    }

    public function update(UpdateProductRequest $request, string $id, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();
        $product = Product::withTrashed()->findOrFail($id);

        $updated = DB::transaction(function () use ($request, $product, $validated, $logger): Product {
            $primaryImageId = $validated['primary_image_id'] ?? null;
            if ($request->hasFile('thumbnail')) {
                $asset = $this->lifecycle->storeUploadedMedia(
                    file: $request->file('thumbnail'),
                    collection: 'products',
                    uploadedBy: $request->user()?->id,
                    altEn: $validated['translations']['en']['name'] ?? null,
                    altKm: $validated['translations']['km']['name'] ?? null,
                );
                $primaryImageId = $asset->id;
            }

            $product->update([
                'row_no' => $validated['row_no'],
                'category_id' => $validated['category_id'],
                'sku' => $validated['sku'],
                'npk_formula' => $validated['npk_formula'] ?? null,
                'formulation_type' => $validated['formulation_type'],
                'packaging_variants' => $validated['packaging_variants'] ?? [],
                'nutrients' => $validated['nutrients'] ?? [],
                'application_schedules' => $validated['application_schedules'] ?? [],
                'primary_image_id' => $primaryImageId,
                'gallery_image_ids' => $validated['gallery_image_ids'] ?? [],
                'brochure_media_id' => $validated['brochure_media_id'] ?? null,
                'is_featured' => $validated['is_featured'],
                'is_active' => $validated['is_active'],
                'published_at' => $validated['published_at'] ?? $product->published_at,
            ]);

            $product->crops()->sync($validated['crop_ids'] ?? []);
            $this->lifecycle->syncTranslations($product, $validated['translations']);
            $logger->logModel('update', $product, ['sku' => $product->sku]);

            return $product->load(['translations', 'category.translations', 'crops.translations', 'primaryImage', 'brochureMedia']);
        });

        return $this->successResponse((new ProductResource($updated))->resolve(), 'Product updated.');
    }

    public function delete(DeleteProductRequest $request, string $id): JsonResponse
    {
        $product = Product::query()->findOrFail($id);
        $this->lifecycle->softDelete($product);

        return $this->successResponse(message: 'Product moved to trash.');
    }

    public function restore(RestoreProductRequest $request, string $id): JsonResponse
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $this->lifecycle->restore($product);

        return $this->successResponse((new ProductResource($product->load(['translations', 'category.translations', 'crops.translations'])))->resolve(), 'Product restored.');
    }

    public function destroy(DestroyProductRequest $request, string $id): JsonResponse
    {
        $product = Product::withTrashed()->findOrFail($id);
        $this->lifecycle->forceDestroy($product);

        return $this->successResponse(message: 'Product permanently deleted.');
    }

    public function bulkDelete(BulkDeleteProductRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkSoftDelete(Product::class, $ids);

        return $this->successResponse(['count' => $count], 'Products moved to trash.');
    }

    public function bulkDestroy(BulkDestroyProductRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkForceDestroy(Product::class, $ids);

        return $this->successResponse(['count' => $count], 'Products permanently deleted.');
    }

    public function reorder(ReorderProductRequest $request): JsonResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Product::class, $items);

        return $this->successResponse(message: 'Products reordered.');
    }
}
