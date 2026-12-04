<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\Sponsor\BulkDeleteSponsorRequest;
use App\Http\Requests\Admin\Sponsor\BulkDestroySponsorRequest;
use App\Http\Requests\Admin\Sponsor\DeleteSponsorRequest;
use App\Http\Requests\Admin\Sponsor\DestroySponsorRequest;
use App\Http\Requests\Admin\Sponsor\ReorderSponsorRequest;
use App\Http\Requests\Admin\Sponsor\RestoreSponsorRequest;
use App\Http\Requests\Admin\Sponsor\StoreSponsorRequest;
use App\Http\Requests\Admin\Sponsor\UpdateSponsorRequest;
use App\Http\Resources\MediaAssetResource;
use App\Http\Resources\SponsorResource;
use App\Models\MediaAsset;
use App\Models\Sponsor;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class SponsorController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->authorizeView($request, Sponsor::class);

        $query = $this->applyTrashedFilter(
            Sponsor::query()->with(['logo']),
            $request,
        );
        $this->applySort($query, $request, ['row_no', 'name', 'is_active']);

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('name', $like)
                    ->orWhereLike('name_km', $like);
            });
        }

        return Inertia::render('Admin/Sponsors/Index', [
            'sponsors' => $this->paginatedPayload($query->paginate(20)->withQueryString(), SponsorResource::class),
            'mediaAssets' => MediaAssetResource::collection(MediaAsset::query()->ordered()->limit(60)->get())->resolve(),
            'filters' => [
                'search' => $search,
                'trashed' => $request->string('trashed', 'without')->toString(),
                'sort' => $request->string('sort')->toString(),
                'dir' => $request->string('dir')->toString(),
            ],
            'trashedCount' => Sponsor::onlyTrashed()->count(),
        ]);
    }

    public function store(StoreSponsorRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $logger): void {
            $logoId = $validated['logo_id'] ?? null;
            if ($request->hasFile('logo')) {
                $asset = $this->lifecycle->storeUploadedMedia(
                    file: $request->file('logo'),
                    collection: 'sponsors',
                    uploadedBy: $request->user()?->id,
                    altEn: $validated['name'],
                    altKm: $validated['name_km'] ?? $validated['name'],
                );
                $logoId = $asset->id;
            }

            $sponsor = Sponsor::query()->create([
                'row_no' => $validated['row_no'],
                'name' => $validated['name'],
                'name_km' => $validated['name_km'] ?? null,
                'logo_id' => $logoId,
                'website_url' => $validated['website_url'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $logger->logModel('create', $sponsor);
        });

        return back()->with('success', 'Sponsor created successfully.');
    }

    public function update(UpdateSponsorRequest $request, string $id, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();
        $sponsor = Sponsor::withTrashed()->findOrFail($id);

        DB::transaction(function () use ($request, $sponsor, $validated, $logger): void {
            $logoId = $validated['logo_id'] ?? null;
            if ($request->hasFile('logo')) {
                $asset = $this->lifecycle->storeUploadedMedia(
                    file: $request->file('logo'),
                    collection: 'sponsors',
                    uploadedBy: $request->user()?->id,
                    altEn: $validated['name'],
                    altKm: $validated['name_km'] ?? $validated['name'],
                );
                $logoId = $asset->id;
            }

            $sponsor->update([
                'row_no' => $validated['row_no'],
                'name' => $validated['name'],
                'name_km' => $validated['name_km'] ?? null,
                'logo_id' => $logoId,
                'website_url' => $validated['website_url'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $logger->logModel('update', $sponsor);
        });

        return back()->with('success', 'Sponsor updated successfully.');
    }

    public function delete(DeleteSponsorRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->softDelete(Sponsor::query()->findOrFail($id));

        return back()->with('success', 'Sponsor moved to Trash.');
    }

    public function restore(RestoreSponsorRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->restore(Sponsor::onlyTrashed()->findOrFail($id));

        return back()->with('success', 'Sponsor restored.');
    }

    public function destroy(DestroySponsorRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->forceDestroy(Sponsor::withTrashed()->findOrFail($id));

        return back()->with('success', 'Sponsor permanently deleted.');
    }

    public function bulkDelete(BulkDeleteSponsorRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkSoftDelete(Sponsor::class, $ids);

        return back()->with('success', 'Selected sponsors moved to Trash.');
    }

    public function bulkDestroy(BulkDestroySponsorRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkForceDestroy(Sponsor::class, $ids);

        return back()->with('success', 'Selected sponsors permanently deleted.');
    }

    public function reorder(ReorderSponsorRequest $request): RedirectResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Sponsor::class, $items);

        return back()->with('success', 'Sponsor order updated.');
    }
}
