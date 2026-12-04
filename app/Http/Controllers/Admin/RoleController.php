<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\Role\BulkDeleteRoleRequest;
use App\Http\Requests\Admin\Role\BulkDestroyRoleRequest;
use App\Http\Requests\Admin\Role\DeleteRoleRequest;
use App\Http\Requests\Admin\Role\DestroyRoleRequest;
use App\Http\Requests\Admin\Role\ReorderRoleRequest;
use App\Http\Requests\Admin\Role\RestoreRoleRequest;
use App\Http\Requests\Admin\Role\StoreRoleRequest;
use App\Http\Requests\Admin\Role\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use App\Models\Permission;
use App\Models\Role;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class RoleController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->authorizeView($request, Role::class);

        $query = $this->applyTrashedFilter(
            Role::query()->with(['permissions']),
            $request,
        );
        $this->applySort($query, $request, ['row_no', 'name', 'slug']);

        if ($search = $request->string('search')->trim()->toString()) {
            $query->whereLike('name', '%'.$search.'%');
        }

        $permissions = Permission::query()
            ->ordered('module', 'asc')
            ->get()
            ->map(fn (Permission $p): array => [
                'id' => $p->id,
                'name' => $p->name,
                'module' => $p->module,
                'action' => $p->action,
            ])
            ->values()
            ->all();

        return Inertia::render('Admin/Roles/Index', [
            'roles' => $this->paginatedPayload($query->paginate(20)->withQueryString(), RoleResource::class),
            'permissions' => $permissions,
            'filters' => [
                'search' => $search,
                'trashed' => $request->string('trashed', 'without')->toString(),
                'sort' => $request->string('sort')->toString(),
                'dir' => $request->string('dir')->toString(),
            ],
            'trashedCount' => Role::onlyTrashed()->count(),
        ]);
    }

    public function store(StoreRoleRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $logger): void {
            $role = Role::query()->create([
                'row_no' => $validated['row_no'],
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'description' => $validated['description'] ?? null,
                'is_system' => false,
            ]);

            $role->permissions()->sync($validated['permission_ids']);
            $logger->logModel('create', $role, ['slug' => $role->slug]);
        });

        return back()->with('success', 'Role created successfully.');
    }

    public function update(UpdateRoleRequest $request, string $id, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();
        $role = Role::withTrashed()->findOrFail($id);

        DB::transaction(function () use ($role, $validated, $logger): void {
            $role->update([
                'row_no' => $validated['row_no'],
                'name' => $validated['name'],
                'slug' => $role->is_system ? $role->slug : $validated['slug'],
                'description' => $validated['description'] ?? null,
            ]);

            $role->permissions()->sync($validated['permission_ids']);
            $logger->logModel('update', $role, ['slug' => $role->slug]);
        });

        return back()->with('success', 'Role updated successfully.');
    }

    public function delete(DeleteRoleRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->softDelete(Role::query()->findOrFail($id));

        return back()->with('success', 'Role moved to Trash.');
    }

    public function restore(RestoreRoleRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->restore(Role::onlyTrashed()->findOrFail($id));

        return back()->with('success', 'Role restored.');
    }

    public function destroy(DestroyRoleRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->forceDestroy(Role::withTrashed()->findOrFail($id));

        return back()->with('success', 'Role permanently deleted.');
    }

    public function bulkDelete(BulkDeleteRoleRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkSoftDelete(Role::class, $ids);

        return back()->with('success', 'Selected roles moved to Trash.');
    }

    public function bulkDestroy(BulkDestroyRoleRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkForceDestroy(Role::class, $ids);

        return back()->with('success', 'Selected roles permanently deleted.');
    }

    public function reorder(ReorderRoleRequest $request): RedirectResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Role::class, $items);

        return back()->with('success', 'Role order updated.');
    }
}
