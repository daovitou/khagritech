<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\Role\BulkDeleteRoleRequest;
use App\Http\Requests\Admin\Role\BulkDestroyRoleRequest;
use App\Http\Requests\Admin\Role\DeleteRoleRequest;
use App\Http\Requests\Admin\Role\DestroyRoleRequest;
use App\Http\Requests\Admin\Role\ReorderRoleRequest;
use App\Http\Requests\Admin\Role\RestoreRoleRequest;
use App\Http\Requests\Admin\Role\StoreRoleRequest;
use App\Http\Requests\Admin\Role\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use App\Models\Role;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManageRoleController extends BaseManageApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeView($request, Role::class);

        $query = $this->applyTrashedFilter(
            Role::query()->with(['permissions']),
            $request,
        )->ordered();

        $perPage = min(max($request->integer('per_page', 30), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), RoleResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorizeView($request, Role::class);

        $role = Role::withTrashed()->with(['permissions'])->findOrFail($id);

        return $this->successResponse((new RoleResource($role))->resolve());
    }

    public function store(StoreRoleRequest $request, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();

        $role = DB::transaction(function () use ($validated, $logger): Role {
            $role = Role::query()->create([
                'row_no' => $validated['row_no'],
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'description' => $validated['description'] ?? null,
                'is_system' => false,
            ]);

            $role->permissions()->sync($validated['permission_ids']);
            $logger->logModel('create', $role, ['slug' => $role->slug]);

            return $role->load('permissions');
        });

        return $this->successResponse((new RoleResource($role))->resolve(), 'Role created.', 201);
    }

    public function update(UpdateRoleRequest $request, string $id, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();
        $role = Role::withTrashed()->findOrFail($id);

        $updated = DB::transaction(function () use ($role, $validated, $logger): Role {
            $role->update([
                'row_no' => $validated['row_no'],
                'name' => $validated['name'],
                'slug' => $role->is_system ? $role->slug : $validated['slug'],
                'description' => $validated['description'] ?? null,
            ]);

            $role->permissions()->sync($validated['permission_ids']);
            $logger->logModel('update', $role, ['slug' => $role->slug]);

            return $role->load('permissions');
        });

        return $this->successResponse((new RoleResource($updated))->resolve(), 'Role updated.');
    }

    public function delete(DeleteRoleRequest $request, string $id): JsonResponse
    {
        $role = Role::query()->findOrFail($id);
        $this->lifecycle->softDelete($role);

        return $this->successResponse(message: 'Role moved to trash.');
    }

    public function restore(RestoreRoleRequest $request, string $id): JsonResponse
    {
        $role = Role::onlyTrashed()->findOrFail($id);
        $this->lifecycle->restore($role);

        return $this->successResponse((new RoleResource($role->load('permissions')))->resolve(), 'Role restored.');
    }

    public function destroy(DestroyRoleRequest $request, string $id): JsonResponse
    {
        $role = Role::withTrashed()->findOrFail($id);
        $this->lifecycle->forceDestroy($role);

        return $this->successResponse(message: 'Role permanently deleted.');
    }

    public function bulkDelete(BulkDeleteRoleRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkSoftDelete(Role::class, $ids);

        return $this->successResponse(['count' => $count], 'Roles moved to trash.');
    }

    public function bulkDestroy(BulkDestroyRoleRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkForceDestroy(Role::class, $ids);

        return $this->successResponse(['count' => $count], 'Roles permanently deleted.');
    }

    public function reorder(ReorderRoleRequest $request): JsonResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Role::class, $items);

        return $this->successResponse(message: 'Roles reordered.');
    }
}
