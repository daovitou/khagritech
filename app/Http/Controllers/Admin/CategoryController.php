<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\Category\BulkDeleteCategoryRequest;
use App\Http\Requests\Admin\Category\BulkDestroyCategoryRequest;
use App\Http\Requests\Admin\Category\DeleteCategoryRequest;
use App\Http\Requests\Admin\Category\DestroyCategoryRequest;
use App\Http\Requests\Admin\Category\ReorderCategoryRequest;
use App\Http\Requests\Admin\Category\RestoreCategoryRequest;
use App\Http\Requests\Admin\Category\StoreCategoryRequest;
use App\Http\Requests\Admin\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\MediaAssetResource;
use App\Models\Category;
use App\Models\MediaAsset;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->authorizeView($request, Category::class);

        $query = $this->applyTrashedFilter(
            Category::query()->with(['translations', 'image']),
            $request,
        );
        $this->applySort($query, $request, ['row_no', 'code', 'is_active']);

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('code', $like)
                    ->orWhereHas('translations', fn (Builder $t) => $t->whereLike('name', $like));
            });
        }

        return Inertia::render('Admin/Categories/Index', [
            'categories' => $this->paginatedPayload($query->paginate(12)->withQueryString(), CategoryResource::class),
            'mediaAssets' => MediaAssetResource::collection(MediaAsset::query()->ordered()->limit(60)->get())->resolve(),
            'filters' => [
                'search' => $search,
                'trashed' => $request->string('trashed', 'without')->toString(),
                'sort' => $request->string('sort')->toString(),
                'dir' => $request->string('dir')->toString(),
            ],
            'trashedCount' => Category::onlyTrashed()->count(),
        ]);
    }

    public function store(StoreCategoryRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $logger): void {
            $category = Category::query()->create([
                'row_no' => $validated['row_no'],
                'code' => $validated['code'] ?? null,
                'icon' => $validated['icon'] ?? null,
                'image_id' => $validated['image_id'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($category, $validated['translations']);
            $logger->logModel('create', $category, ['code' => $category->code]);
        });

        return back()->with('success', 'Category created successfully.');
    }

    public function update(UpdateCategoryRequest $request, string $id, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();
        $category = Category::withTrashed()->findOrFail($id);

        DB::transaction(function () use ($category, $validated, $logger): void {
            $category->update([
                'row_no' => $validated['row_no'],
                'code' => $validated['code'] ?? null,
                'icon' => $validated['icon'] ?? null,
                'image_id' => $validated['image_id'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($category, $validated['translations']);
            $logger->logModel('update', $category, ['code' => $category->code]);
        });

        return back()->with('success', 'Category updated successfully.');
    }

    public function delete(DeleteCategoryRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->softDelete(Category::query()->findOrFail($id));

        return back()->with('success', 'Category moved to Trash.');
    }

    public function restore(RestoreCategoryRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->restore(Category::onlyTrashed()->findOrFail($id));

        return back()->with('success', 'Category restored.');
    }

    public function destroy(DestroyCategoryRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->forceDestroy(Category::withTrashed()->findOrFail($id));

        return back()->with('success', 'Category permanently deleted.');
    }

    public function bulkDelete(BulkDeleteCategoryRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkSoftDelete(Category::class, $ids);

        return back()->with('success', 'Selected categories moved to Trash.');
    }

    public function bulkDestroy(BulkDestroyCategoryRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkForceDestroy(Category::class, $ids);

        return back()->with('success', 'Selected categories permanently deleted.');
    }

    public function reorder(ReorderCategoryRequest $request): RedirectResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Category::class, $items);

        return back()->with('success', 'Category order updated.');
    }
}
