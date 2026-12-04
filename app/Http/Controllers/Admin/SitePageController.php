<?php

namespace App\Http\Controllers\Admin;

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
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class SitePageController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->authorizeView($request, SitePage::class);

        $query = $this->applyTrashedFilter(
            SitePage::query()->with(['translations']),
            $request,
        );
        $this->applySort($query, $request, ['row_no', 'page_key', 'is_active']);

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('page_key', $like)
                    ->orWhereHas('translations', fn (Builder $t) => $t->whereLike('title', $like));
            });
        }

        return Inertia::render('Admin/Pages/Index', [
            'pages' => $this->paginatedPayload($query->paginate(12)->withQueryString(), SitePageResource::class),
            'filters' => [
                'search' => $search,
                'trashed' => $request->string('trashed', 'without')->toString(),
                'sort' => $request->string('sort')->toString(),
                'dir' => $request->string('dir')->toString(),
            ],
            'trashedCount' => SitePage::onlyTrashed()->count(),
        ]);
    }

    public function create(Request $request): Response
    {
        abort_unless($request->user()?->can('create', SitePage::class) ?? false, 403);

        return Inertia::render('Admin/Pages/Form', [
            'page' => null,
        ]);
    }

    public function store(StoreSitePageRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $logger): void {
            $page = SitePage::query()->create([
                'row_no' => $validated['row_no'],
                'page_key' => $validated['page_key'],
                'is_system' => false,
                'is_active' => $validated['is_active'],
                'extra_data' => $validated['extra_data'] ?? [],
            ]);

            $this->lifecycle->syncTranslations($page, $validated['translations']);
            $logger->logModel('create', $page);
        });

        return redirect()->route('admin.pages.index')->with('success', 'Site page created successfully.');
    }

    public function edit(Request $request, string $id): Response
    {
        $page = SitePage::withTrashed()
            ->with(['translations'])
            ->findOrFail($id);

        abort_unless($request->user()?->can('update', $page) ?? false, 403);

        return Inertia::render('Admin/Pages/Form', [
            'page' => (new SitePageResource($page))->resolve(),
        ]);
    }

    public function update(UpdateSitePageRequest $request, string $id, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();
        $page = SitePage::withTrashed()->findOrFail($id);

        DB::transaction(function () use ($page, $validated, $logger): void {
            $page->update([
                'row_no' => $validated['row_no'],
                'page_key' => $page->is_system ? $page->page_key : $validated['page_key'],
                'is_active' => $validated['is_active'],
                'extra_data' => $validated['extra_data'] ?? [],
            ]);

            $this->lifecycle->syncTranslations($page, $validated['translations']);
            $logger->logModel('update', $page);
        });

        return redirect()->route('admin.pages.index')->with('success', 'Site page updated successfully.');
    }

    public function delete(DeleteSitePageRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->softDelete(SitePage::query()->findOrFail($id));

        return back()->with('success', 'Site page moved to Trash.');
    }

    public function restore(RestoreSitePageRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->restore(SitePage::onlyTrashed()->findOrFail($id));

        return back()->with('success', 'Site page restored.');
    }

    public function destroy(DestroySitePageRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->forceDestroy(SitePage::withTrashed()->findOrFail($id));

        return back()->with('success', 'Site page permanently deleted.');
    }

    public function bulkDelete(BulkDeleteSitePageRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkSoftDelete(SitePage::class, $ids);

        return back()->with('success', 'Selected site pages moved to Trash.');
    }

    public function bulkDestroy(BulkDestroySitePageRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkForceDestroy(SitePage::class, $ids);

        return back()->with('success', 'Selected site pages permanently deleted.');
    }

    public function reorder(ReorderSitePageRequest $request): RedirectResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(SitePage::class, $items);

        return back()->with('success', 'Site page order updated.');
    }
}
