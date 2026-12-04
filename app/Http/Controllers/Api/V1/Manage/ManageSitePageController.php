<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\SitePage\BulkDeleteSitePageRequest;
use App\Http\Requests\Admin\SitePage\BulkDestroySitePageRequest;
use App\Http\Requests\Admin\SitePage\DeleteSitePageRequest;
use App\Http\Requests\Admin\SitePage\DestroySitePageRequest;
use App\Http\Requests\Admin\SitePage\ReorderSitePageRequest;
use App\Http\Requests\Admin\SitePage\RestoreSitePageRequest;
use App\Http\Requests\Admin\SitePage\StoreSitePageRequest;
use App\Http\Requests\Admin\SitePage\UpdateSitePageRequest;
use App\Http\Resources\SitePageResource;
use App\Models\SitePage;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManageSitePageController extends BaseManageApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeView($request, SitePage::class);

        $query = $this->applyTrashedFilter(
            SitePage::query()->with(['translations']),
            $request,
        )->ordered('page_key');

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('page_key', $like)
                    ->orWhereHas('translations', fn (Builder $t) => $t->whereLike('title', $like));
            });
        }

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), SitePageResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorizeView($request, SitePage::class);

        $page = SitePage::withTrashed()
            ->with(['translations'])
            ->findOrFail($id);

        return $this->successResponse((new SitePageResource($page))->resolve());
    }

    public function store(StoreSitePageRequest $request, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();

        $page = DB::transaction(function () use ($validated, $logger): SitePage {
            $page = SitePage::query()->create([
                'row_no' => $validated['row_no'],
                'page_key' => $validated['page_key'],
                'is_system' => false,
                'is_active' => $validated['is_active'],
                'extra_data' => $validated['extra_data'] ?? [],
            ]);

            $this->lifecycle->syncTranslations($page, $validated['translations']);
            $logger->logModel('create', $page);

            return $page->load(['translations']);
        });

        return $this->successResponse((new SitePageResource($page))->resolve(), 'Site page created.', 201);
    }

    public function update(UpdateSitePageRequest $request, string $id, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();
        $page = SitePage::withTrashed()->findOrFail($id);

        $updated = DB::transaction(function () use ($page, $validated, $logger): SitePage {
            $page->update([
                'row_no' => $validated['row_no'],
                'page_key' => $page->is_system ? $page->page_key : $validated['page_key'],
                'is_active' => $validated['is_active'],
                'extra_data' => $validated['extra_data'] ?? [],
            ]);

            $this->lifecycle->syncTranslations($page, $validated['translations']);
            $logger->logModel('update', $page);

            return $page->load(['translations']);
        });

        return $this->successResponse((new SitePageResource($updated))->resolve(), 'Site page updated.');
    }

    public function delete(DeleteSitePageRequest $request, string $id): JsonResponse
    {
        $page = SitePage::query()->findOrFail($id);
        $this->lifecycle->softDelete($page);

        return $this->successResponse(message: 'Site page moved to trash.');
    }

    public function restore(RestoreSitePageRequest $request, string $id): JsonResponse
    {
        $page = SitePage::onlyTrashed()->findOrFail($id);
        $this->lifecycle->restore($page);

        return $this->successResponse((new SitePageResource($page->load(['translations'])))->resolve(), 'Site page restored.');
    }

    public function destroy(DestroySitePageRequest $request, string $id): JsonResponse
    {
        $page = SitePage::withTrashed()->findOrFail($id);
        $this->lifecycle->forceDestroy($page);

        return $this->successResponse(message: 'Site page permanently deleted.');
    }

    public function bulkDelete(BulkDeleteSitePageRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkSoftDelete(SitePage::class, $ids);

        return $this->successResponse(['count' => $count], 'Site pages moved to trash.');
    }

    public function bulkDestroy(BulkDestroySitePageRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkForceDestroy(SitePage::class, $ids);

        return $this->successResponse(['count' => $count], 'Site pages permanently deleted.');
    }

    public function reorder(ReorderSitePageRequest $request): JsonResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(SitePage::class, $items);

        return $this->successResponse(message: 'Site pages reordered.');
    }
}
