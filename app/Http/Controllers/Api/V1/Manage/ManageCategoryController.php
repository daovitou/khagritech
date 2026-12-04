<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\Category\BulkDeleteCategoryRequest;
use App\Http\Requests\Admin\Category\BulkDestroyCategoryRequest;
use App\Http\Requests\Admin\Category\DeleteCategoryRequest;
use App\Http\Requests\Admin\Category\DestroyCategoryRequest;
use App\Http\Requests\Admin\Category\ReorderCategoryRequest;
use App\Http\Requests\Admin\Category\RestoreCategoryRequest;
use App\Http\Requests\Admin\Category\StoreCategoryRequest;
use App\Http\Requests\Admin\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManageCategoryController extends BaseManageApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeView($request, Category::class);

        $query = $this->applyTrashedFilter(
            Category::query()->with(['translations', 'image']),
            $request,
        )->ordered();

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('code', $like)
                    ->orWhereHas('translations', fn (Builder $t) => $t->whereLike('name', $like));
            });
        }

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), CategoryResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorizeView($request, Category::class);

        $category = Category::withTrashed()->with(['translations', 'image'])->findOrFail($id);

        return $this->successResponse((new CategoryResource($category))->resolve());
    }

    public function store(StoreCategoryRequest $request, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();

        $category = DB::transaction(function () use ($validated, $logger): Category {
            $category = Category::query()->create([
                'row_no' => $validated['row_no'],
                'code' => $validated['code'] ?? null,
                'icon' => $validated['icon'] ?? null,
                'image_id' => $validated['image_id'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($category, $validated['translations']);
            $logger->logModel('create', $category, ['code' => $category->code]);

            return $category->load(['translations', 'image']);
        });

        return $this->successResponse((new CategoryResource($category))->resolve(), 'Category created.', 201);
    }

    public function update(UpdateCategoryRequest $request, string $id, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();
        $category = Category::withTrashed()->findOrFail($id);

        $updated = DB::transaction(function () use ($category, $validated, $logger): Category {
            $category->update([
                'row_no' => $validated['row_no'],
                'code' => $validated['code'] ?? null,
                'icon' => $validated['icon'] ?? null,
                'image_id' => $validated['image_id'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($category, $validated['translations']);
            $logger->logModel('update', $category, ['code' => $category->code]);

            return $category->load(['translations', 'image']);
        });

        return $this->successResponse((new CategoryResource($updated))->resolve(), 'Category updated.');
    }

    public function delete(DeleteCategoryRequest $request, string $id): JsonResponse
    {
        $category = Category::query()->findOrFail($id);
        $this->lifecycle->softDelete($category);

        return $this->successResponse(message: 'Category moved to trash.');
    }

    public function restore(RestoreCategoryRequest $request, string $id): JsonResponse
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $this->lifecycle->restore($category);

        return $this->successResponse((new CategoryResource($category->load(['translations', 'image'])))->resolve(), 'Category restored.');
    }

    public function destroy(DestroyCategoryRequest $request, string $id): JsonResponse
    {
        $category = Category::withTrashed()->findOrFail($id);
        $this->lifecycle->forceDestroy($category);

        return $this->successResponse(message: 'Category permanently deleted.');
    }

    public function bulkDelete(BulkDeleteCategoryRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkSoftDelete(Category::class, $ids);

        return $this->successResponse(['count' => $count], 'Categories moved to trash.');
    }

    public function bulkDestroy(BulkDestroyCategoryRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkForceDestroy(Category::class, $ids);

        return $this->successResponse(['count' => $count], 'Categories permanently deleted.');
    }

    public function reorder(ReorderCategoryRequest $request): JsonResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Category::class, $items);

        return $this->successResponse(message: 'Categories reordered.');
    }
}
