<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\ActivityLog\BulkDeleteActivityLogRequest;
use App\Http\Requests\Admin\ActivityLog\BulkDestroyActivityLogRequest;
use App\Http\Requests\Admin\ActivityLog\DeleteActivityLogRequest;
use App\Http\Requests\Admin\ActivityLog\DestroyActivityLogRequest;
use App\Http\Requests\Admin\ActivityLog\RestoreActivityLogRequest;
use App\Http\Resources\ActivityLogResource;
use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ManageActivityLogController extends BaseManageApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeView($request, ActivityLog::class);

        $query = $this->applyTrashedFilter(
            ActivityLog::query()->with(['user']),
            $request,
        )->ordered();

        if ($action = $request->string('action')->trim()->toString()) {
            $query->where('action', $action);
        }

        $perPage = min(max($request->integer('per_page', 25), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), ActivityLogResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorizeView($request, ActivityLog::class);

        $log = ActivityLog::withTrashed()->with(['user'])->findOrFail($id);

        return $this->successResponse((new ActivityLogResource($log))->resolve());
    }

    public function delete(DeleteActivityLogRequest $request, string $id): JsonResponse
    {
        $log = ActivityLog::query()->findOrFail($id);
        $this->lifecycle->softDelete($log);

        return $this->successResponse(message: 'Activity log moved to trash.');
    }

    public function restore(RestoreActivityLogRequest $request, string $id): JsonResponse
    {
        $log = ActivityLog::onlyTrashed()->findOrFail($id);
        $this->lifecycle->restore($log);

        return $this->successResponse((new ActivityLogResource($log))->resolve(), 'Activity log restored.');
    }

    public function destroy(DestroyActivityLogRequest $request, string $id): JsonResponse
    {
        $log = ActivityLog::withTrashed()->findOrFail($id);
        $this->lifecycle->forceDestroy($log);

        return $this->successResponse(message: 'Activity log permanently deleted.');
    }

    public function bulkDelete(BulkDeleteActivityLogRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkSoftDelete(ActivityLog::class, $ids);

        return $this->successResponse(['count' => $count], 'Activity logs moved to trash.');
    }

    public function bulkDestroy(BulkDestroyActivityLogRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkForceDestroy(ActivityLog::class, $ids);

        return $this->successResponse(['count' => $count], 'Activity logs permanently deleted.');
    }
}
