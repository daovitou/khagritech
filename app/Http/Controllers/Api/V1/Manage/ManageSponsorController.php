<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\Sponsor\BulkDeleteSponsorRequest;
use App\Http\Requests\Admin\Sponsor\BulkDestroySponsorRequest;
use App\Http\Requests\Admin\Sponsor\DeleteSponsorRequest;
use App\Http\Requests\Admin\Sponsor\DestroySponsorRequest;
use App\Http\Requests\Admin\Sponsor\ReorderSponsorRequest;
use App\Http\Requests\Admin\Sponsor\RestoreSponsorRequest;
use App\Http\Requests\Admin\Sponsor\StoreSponsorRequest;
use App\Http\Requests\Admin\Sponsor\UpdateSponsorRequest;
use App\Http\Resources\SponsorResource;
use App\Models\Sponsor;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManageSponsorController extends BaseManageApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeView($request, Sponsor::class);

        $query = $this->applyTrashedFilter(
            Sponsor::query()->with(['logo']),
            $request,
        )->ordered('name');

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('name', $like)
                    ->orWhereLike('name_km', $like);
            });
        }

        $perPage = min(max($request->integer('per_page', 20), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), SponsorResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorizeView($request, Sponsor::class);

        $sponsor = Sponsor::withTrashed()->with(['logo'])->findOrFail($id);

        return $this->successResponse((new SponsorResource($sponsor))->resolve());
    }

    public function store(StoreSponsorRequest $request, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();

        $sponsor = DB::transaction(function () use ($request, $validated, $logger): Sponsor {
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

            return $sponsor->load(['logo']);
        });

        return $this->successResponse((new SponsorResource($sponsor))->resolve(), 'Sponsor created.', 201);
    }

    public function update(UpdateSponsorRequest $request, string $id, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();
        $sponsor = Sponsor::withTrashed()->findOrFail($id);

        $updated = DB::transaction(function () use ($request, $sponsor, $validated, $logger): Sponsor {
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

            return $sponsor->load(['logo']);
        });

        return $this->successResponse((new SponsorResource($updated))->resolve(), 'Sponsor updated.');
    }

    public function delete(DeleteSponsorRequest $request, string $id): JsonResponse
    {
        $sponsor = Sponsor::query()->findOrFail($id);
        $this->lifecycle->softDelete($sponsor);

        return $this->successResponse(message: 'Sponsor moved to trash.');
    }

    public function restore(RestoreSponsorRequest $request, string $id): JsonResponse
    {
        $sponsor = Sponsor::onlyTrashed()->findOrFail($id);
        $this->lifecycle->restore($sponsor);

        return $this->successResponse((new SponsorResource($sponsor->load(['logo'])))->resolve(), 'Sponsor restored.');
    }

    public function destroy(DestroySponsorRequest $request, string $id): JsonResponse
    {
        $sponsor = Sponsor::withTrashed()->findOrFail($id);
        $this->lifecycle->forceDestroy($sponsor);

        return $this->successResponse(message: 'Sponsor permanently deleted.');
    }

    public function bulkDelete(BulkDeleteSponsorRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkSoftDelete(Sponsor::class, $ids);

        return $this->successResponse(['count' => $count], 'Sponsors moved to trash.');
    }

    public function bulkDestroy(BulkDestroySponsorRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkForceDestroy(Sponsor::class, $ids);

        return $this->successResponse(['count' => $count], 'Sponsors permanently deleted.');
    }

    public function reorder(ReorderSponsorRequest $request): JsonResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Sponsor::class, $items);

        return $this->successResponse(message: 'Sponsors reordered.');
    }
}
