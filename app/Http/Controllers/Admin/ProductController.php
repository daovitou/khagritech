<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\Product\BulkDeleteProductRequest;
use App\Http\Requests\Admin\Product\BulkDestroyProductRequest;
use App\Http\Requests\Admin\Product\DeleteProductRequest;
use App\Http\Requests\Admin\Product\DestroyProductRequest;
use App\Http\Requests\Admin\Product\ReorderProductRequest;
use App\Http\Requests\Admin\Product\RestoreProductRequest;
use App\Http\Requests\Admin\Product\StoreProductRequest;
use App\Http\Requests\Admin\Product\UpdateProductRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CropResource;
use App\Http\Resources\MediaAssetResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Crop;
use App\Models\MediaAsset;
use App\Models\Product;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->authorizeView($request, Product::class);

        $query = $this->applyTrashedFilter(
            Product::query()->with(['translations', 'category.translations', 'crops.translations', 'primaryImage']),
            $request,
        );
        $this->applySort($query, $request, ['row_no', 'sku', 'npk_formula', 'is_active']);

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('sku', $like)
                    ->orWhereLike('npk_formula', $like)
                    ->orWhereHas('translations', fn (Builder $t) => $t->whereLike('name', $like));
            });
        }

        return Inertia::render('Admin/Products/Index', [
            'products' => $this->paginatedPayload($query->paginate(12)->withQueryString(), ProductResource::class),
            'filters' => [
                'search' => $search,
                'trashed' => $request->string('trashed', 'without')->toString(),
                'sort' => $request->string('sort')->toString(),
                'dir' => $request->string('dir')->toString(),
            ],
            'trashedCount' => Product::onlyTrashed()->count(),
        ]);
    }

    public function create(Request $request): Response
    {
        abort_unless($request->user()?->can('create', Product::class) ?? false, 403);

        return Inertia::render('Admin/Products/Form', [
            'product' => null,
            'categories' => CategoryResource::collection(Category::query()->with('translations')->ordered()->get())->resolve(),
            'crops' => CropResource::collection(Crop::query()->with('translations')->ordered()->get())->resolve(),
            'mediaAssets' => MediaAssetResource::collection(MediaAsset::query()->ordered()->limit(60)->get())->resolve(),
        ]);
    }

    public function store(StoreProductRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $logger): void {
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
        });

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Request $request, string $id): Response
    {
        $product = Product::withTrashed()
            ->with(['translations', 'category.translations', 'crops.translations', 'primaryImage', 'brochureMedia'])
            ->findOrFail($id);

        abort_unless($request->user()?->can('update', $product) ?? false, 403);

        return Inertia::render('Admin/Products/Form', [
            'product' => (new ProductResource($product))->resolve(),
            'categories' => CategoryResource::collection(Category::query()->with('translations')->ordered()->get())->resolve(),
            'crops' => CropResource::collection(Crop::query()->with('translations')->ordered()->get())->resolve(),
            'mediaAssets' => MediaAssetResource::collection(MediaAsset::query()->ordered()->limit(60)->get())->resolve(),
        ]);
    }

    public function update(UpdateProductRequest $request, string $id, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();
        $product = Product::withTrashed()->findOrFail($id);

        DB::transaction(function () use ($request, $product, $validated, $logger): void {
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
        });

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function delete(DeleteProductRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->softDelete(Product::query()->findOrFail($id));

        return back()->with('success', 'Product moved to Trash.');
    }

    public function restore(RestoreProductRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->restore(Product::onlyTrashed()->findOrFail($id));

        return back()->with('success', 'Product restored.');
    }

    public function destroy(DestroyProductRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->forceDestroy(Product::withTrashed()->findOrFail($id));

        return back()->with('success', 'Product permanently deleted.');
    }

    public function bulkDelete(BulkDeleteProductRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkSoftDelete(Product::class, $ids);

        return back()->with('success', 'Selected products moved to Trash.');
    }

    public function bulkDestroy(BulkDestroyProductRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkForceDestroy(Product::class, $ids);

        return back()->with('success', 'Selected products permanently deleted.');
    }

    public function reorder(ReorderProductRequest $request): RedirectResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Product::class, $items);

        return back()->with('success', 'Product order updated.');
    }
}
