<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\SocialLink\BulkDeleteSocialLinkRequest;
use App\Http\Requests\Admin\SocialLink\BulkDestroySocialLinkRequest;
use App\Http\Requests\Admin\SocialLink\DeleteSocialLinkRequest;
use App\Http\Requests\Admin\SocialLink\DestroySocialLinkRequest;
use App\Http\Requests\Admin\SocialLink\ReorderSocialLinkRequest;
use App\Http\Requests\Admin\SocialLink\RestoreSocialLinkRequest;
use App\Http\Requests\Admin\SocialLink\StoreSocialLinkRequest;
use App\Http\Requests\Admin\SocialLink\UpdateSocialLinkRequest;
use App\Http\Resources\SocialLinkResource;
use App\Models\SocialLink;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManageSocialLinkController extends BaseManageApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeView($request, SocialLink::class);

        $query = $this->applyTrashedFilter(
            SocialLink::query()->with(['customIcon']),
            $request,
        )->ordered('platform');

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('platform', $like)
                    ->orWhereLike('label', $like)
                    ->orWhereLike('label_km', $like)
                    ->orWhereLike('handle', $like);
            });
        }

        $perPage = min(max($request->integer('per_page', 20), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), SocialLinkResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorizeView($request, SocialLink::class);

        $link = SocialLink::withTrashed()->with(['customIcon'])->findOrFail($id);

        return $this->successResponse((new SocialLinkResource($link))->resolve());
    }

    public function store(StoreSocialLinkRequest $request, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();

        $link = DB::transaction(function () use ($request, $validated, $logger): SocialLink {
            $customIconId = $validated['custom_icon_id'] ?? null;
            if ($request->hasFile('custom_icon')) {
                $asset = $this->lifecycle->storeUploadedMedia(
                    file: $request->file('custom_icon'),
                    collection: 'social-icons',
                    uploadedBy: $request->user()?->id,
                    altEn: $validated['label'],
                    altKm: $validated['label_km'] ?? $validated['label'],
                );
                $customIconId = $asset->id;
            }

            $link = SocialLink::query()->create([
                'row_no' => $validated['row_no'],
                'platform' => $validated['platform'],
                'icon' => $validated['icon'] ?? $validated['platform'],
                'custom_icon_id' => $customIconId,
                'label' => $validated['label'],
                'label_km' => $validated['label_km'] ?? null,
                'url' => $validated['url'],
                'handle' => $validated['handle'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $logger->logModel('create', $link);

            return $link->load(['customIcon']);
        });

        return $this->successResponse((new SocialLinkResource($link))->resolve(), 'Social media link created.', 201);
    }

    public function update(UpdateSocialLinkRequest $request, string $id, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();
        $link = SocialLink::withTrashed()->with(['customIcon'])->findOrFail($id);

        $updated = DB::transaction(function () use ($request, $link, $validated, $logger): SocialLink {
            $customIconId = $validated['custom_icon_id'] ?? null;
            if ($request->hasFile('custom_icon')) {
                $asset = $this->lifecycle->storeUploadedMedia(
                    file: $request->file('custom_icon'),
                    collection: 'social-icons',
                    uploadedBy: $request->user()?->id,
                    altEn: $validated['label'],
                    altKm: $validated['label_km'] ?? $validated['label'],
                );
                $customIconId = $asset->id;
            }

            $link->update([
                'row_no' => $validated['row_no'],
                'platform' => $validated['platform'],
                'icon' => $validated['icon'] ?? $validated['platform'],
                'custom_icon_id' => $customIconId,
                'label' => $validated['label'],
                'label_km' => $validated['label_km'] ?? null,
                'url' => $validated['url'],
                'handle' => $validated['handle'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $logger->logModel('update', $link);

            return $link->load(['customIcon']);
        });

        return $this->successResponse((new SocialLinkResource($updated))->resolve(), 'Social media link updated.');
    }

    public function delete(DeleteSocialLinkRequest $request, string $id): JsonResponse
    {
        $link = SocialLink::query()->findOrFail($id);
        $this->lifecycle->softDelete($link);

        return $this->successResponse(message: 'Social media link moved to trash.');
    }

    public function restore(RestoreSocialLinkRequest $request, string $id): JsonResponse
    {
        $link = SocialLink::onlyTrashed()->findOrFail($id);
        $this->lifecycle->restore($link);

        return $this->successResponse((new SocialLinkResource($link))->resolve(), 'Social media link restored.');
    }

    public function destroy(DestroySocialLinkRequest $request, string $id): JsonResponse
    {
        $link = SocialLink::withTrashed()->with(['customIcon'])->findOrFail($id);
        $this->lifecycle->forceDestroy($link);

        return $this->successResponse(message: 'Social media link permanently deleted.');
    }

    public function bulkDelete(BulkDeleteSocialLinkRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkSoftDelete(SocialLink::class, $ids);

        return $this->successResponse(['count' => $count], 'Social media links moved to trash.');
    }

    public function bulkDestroy(BulkDestroySocialLinkRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkForceDestroy(SocialLink::class, $ids);

        return $this->successResponse(['count' => $count], 'Social media links permanently deleted.');
    }

    public function reorder(ReorderSocialLinkRequest $request): JsonResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(SocialLink::class, $items);

        return $this->successResponse(message: 'Social media links reordered.');
    }
}
