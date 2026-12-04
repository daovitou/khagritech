<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\Crop\BulkDeleteCropRequest;
use App\Http\Requests\Admin\Crop\BulkDestroyCropRequest;
use App\Http\Requests\Admin\Crop\DeleteCropRequest;
use App\Http\Requests\Admin\Crop\DestroyCropRequest;
use App\Http\Requests\Admin\Crop\ReorderCropRequest;
use App\Http\Requests\Admin\Crop\RestoreCropRequest;
use App\Http\Requests\Admin\Crop\StoreCropRequest;
use App\Http\Requests\Admin\Crop\UpdateCropRequest;
use App\Http\Resources\CropResource;
use App\Models\Crop;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManageCropController extends BaseManageApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeView($request, Crop::class);

        $query = $this->applyTrashedFilter(
            Crop::query()->with(['translations', 'image']),
            $request,
        )->ordered();

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->whereHas('translations', fn (Builder $t) => $t->whereLike('name', $like));
        }

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), CropResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorizeView($request, Crop::class);

        $crop = Crop::withTrashed()->with(['translations', 'image'])->findOrFail($id);

        return $this->successResponse((new CropResource($crop))->resolve());
    }

    public function store(StoreCropRequest $request, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();

        $crop = DB::transaction(function () use ($validated, $logger): Crop {
            $crop = Crop::query()->create([
                'row_no' => $validated['row_no'],
                'season_type' => $validated['season_type'] ?? null,
                'image_id' => $validated['image_id'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($crop, $validated['translations']);
            $logger->logModel('create', $crop);

            return $crop->load(['translations', 'image']);
        });

        return $this->successResponse((new CropResource($crop))->resolve(), 'Crop created.', 201);
    }

    public function update(UpdateCropRequest $request, string $id, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();
        $crop = Crop::withTrashed()->findOrFail($id);

        $updated = DB::transaction(function () use ($crop, $validated, $logger): Crop {
            $crop->update([
                'row_no' => $validated['row_no'],
                'season_type' => $validated['season_type'] ?? null,
                'image_id' => $validated['image_id'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($crop, $validated['translations']);
            $logger->logModel('update', $crop);

            return $crop->load(['translations', 'image']);
        });

        return $this->successResponse((new CropResource($updated))->resolve(), 'Crop updated.');
    }

    public function delete(DeleteCropRequest $request, string $id): JsonResponse
    {
        $crop = Crop::query()->findOrFail($id);
        $this->lifecycle->softDelete($crop);

        return $this->successResponse(message: 'Crop moved to trash.');
    }

    public function restore(RestoreCropRequest $request, string $id): JsonResponse
    {
        $crop = Crop::onlyTrashed()->findOrFail($id);
        $this->lifecycle->restore($crop);

        return $this->successResponse((new CropResource($crop->load(['translations', 'image'])))->resolve(), 'Crop restored.');
    }

    public function destroy(DestroyCropRequest $request, string $id): JsonResponse
    {
        $crop = Crop::withTrashed()->findOrFail($id);
        $this->lifecycle->forceDestroy($crop);

        return $this->successResponse(message: 'Crop permanently deleted.');
    }

    public function bulkDelete(BulkDeleteCropRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkSoftDelete(Crop::class, $ids);

        return $this->successResponse(['count' => $count], 'Crops moved to trash.');
    }

    public function bulkDestroy(BulkDestroyCropRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkForceDestroy(Crop::class, $ids);

        return $this->successResponse(['count' => $count], 'Crops permanently deleted.');
    }

    public function reorder(ReorderCropRequest $request): JsonResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Crop::class, $items);

        return $this->successResponse(message: 'Crops reordered.');
    }
}
