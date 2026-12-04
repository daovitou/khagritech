<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\MediaAsset\BulkDeleteMediaAssetRequest;
use App\Http\Requests\Admin\MediaAsset\BulkDestroyMediaAssetRequest;
use App\Http\Requests\Admin\MediaAsset\DeleteMediaAssetRequest;
use App\Http\Requests\Admin\MediaAsset\DestroyMediaAssetRequest;
use App\Http\Requests\Admin\MediaAsset\ReorderMediaAssetRequest;
use App\Http\Requests\Admin\MediaAsset\RestoreMediaAssetRequest;
use App\Http\Requests\Admin\MediaAsset\StoreMediaAssetRequest;
use App\Http\Requests\Admin\MediaAsset\UpdateMediaAssetRequest;
use App\Http\Resources\MediaAssetResource;
use App\Models\MediaAsset;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ManageMediaAssetController extends BaseManageApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeView($request, MediaAsset::class);

        $query = $this->applyTrashedFilter(MediaAsset::query(), $request)->ordered();

        if ($collection = $request->string('collection')->trim()->toString()) {
            $query->where('collection', $collection);
        }

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->whereLike('original_name', $like);
        }

        $perPage = min(max($request->integer('per_page', 24), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), MediaAssetResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorizeView($request, MediaAsset::class);

        $asset = MediaAsset::withTrashed()->findOrFail($id);

        return $this->successResponse((new MediaAssetResource($asset))->resolve());
    }

    public function store(StoreMediaAssetRequest $request, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();
        $file = $request->file('file');
        $collection = (string) $validated['collection'];

        $path = $file->store('media/'.$collection, 'public');

        $asset = MediaAsset::query()->create([
            'row_no' => $validated['row_no'] ?? 0,
            'disk' => 'public',
            'path' => (string) $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
            'size_bytes' => $file->getSize() ?: 0,
            'alt_km' => $validated['alt_km'] ?? null,
            'alt_en' => $validated['alt_en'] ?? null,
            'collection' => $collection,
            'uploaded_by' => $request->user()?->id,
        ]);

        $logger->logModel('create', $asset, ['original_name' => $asset->original_name]);

        return $this->successResponse((new MediaAssetResource($asset))->resolve(), 'Media uploaded.', 201);
    }

    public function update(UpdateMediaAssetRequest $request, string $id, ActivityLogger $logger): JsonResponse
    {
        $asset = MediaAsset::withTrashed()->findOrFail($id);
        $asset->update($request->validated());
        $logger->logModel('update', $asset);

        return $this->successResponse((new MediaAssetResource($asset))->resolve(), 'Media updated.');
    }

    public function delete(DeleteMediaAssetRequest $request, string $id): JsonResponse
    {
        $asset = MediaAsset::query()->findOrFail($id);
        $this->lifecycle->softDelete($asset);

        return $this->successResponse(message: 'Media moved to trash.');
    }

    public function restore(RestoreMediaAssetRequest $request, string $id): JsonResponse
    {
        $asset = MediaAsset::onlyTrashed()->findOrFail($id);
        $this->lifecycle->restore($asset);

        return $this->successResponse((new MediaAssetResource($asset))->resolve(), 'Media restored.');
    }

    public function destroy(DestroyMediaAssetRequest $request, string $id): JsonResponse
    {
        $asset = MediaAsset::withTrashed()->findOrFail($id);
        $this->lifecycle->forceDestroy($asset);

        return $this->successResponse(message: 'Media permanently deleted.');
    }

    public function bulkDelete(BulkDeleteMediaAssetRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkSoftDelete(MediaAsset::class, $ids);

        return $this->successResponse(['count' => $count], 'Media items moved to trash.');
    }

    public function bulkDestroy(BulkDestroyMediaAssetRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkForceDestroy(MediaAsset::class, $ids);

        return $this->successResponse(['count' => $count], 'Media items permanently deleted.');
    }

    public function reorder(ReorderMediaAssetRequest $request): JsonResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(MediaAsset::class, $items);

        return $this->successResponse(message: 'Media items reordered.');
    }
}
