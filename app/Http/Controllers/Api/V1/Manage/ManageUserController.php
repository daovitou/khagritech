<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\User\BulkDeleteUserRequest;
use App\Http\Requests\Admin\User\BulkDestroyUserRequest;
use App\Http\Requests\Admin\User\DeleteUserRequest;
use App\Http\Requests\Admin\User\DestroyUserRequest;
use App\Http\Requests\Admin\User\ReorderUserRequest;
use App\Http\Requests\Admin\User\RestoreUserRequest;
use App\Http\Requests\Admin\User\StoreUserRequest;
use App\Http\Requests\Admin\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManageUserController extends BaseManageApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeView($request, User::class);

        $query = $this->applyTrashedFilter(
            User::query()->with(['roles.permissions']),
            $request,
        )->ordered();

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('name', $like)->orWhereLike('email', $like);
            });
        }

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), UserResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorizeView($request, User::class);

        $user = User::withTrashed()->with(['roles.permissions'])->findOrFail($id);

        return $this->successResponse((new UserResource($user))->resolve());
    }

    public function store(StoreUserRequest $request, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated, $logger): User {
            $user = User::query()->create([
                'row_no' => $validated['row_no'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => $validated['password'],
                'is_active' => $validated['is_active'],
            ]);

            $user->roles()->sync($validated['role_ids']);
            $logger->logModel('create', $user, ['email' => $user->email]);

            return $user->load('roles.permissions');
        });

        return $this->successResponse((new UserResource($user))->resolve(), 'User created.', 201);
    }

    public function update(UpdateUserRequest $request, string $id, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();
        $user = User::withTrashed()->findOrFail($id);

        $updated = DB::transaction(function () use ($user, $validated, $logger): User {
            $payload = [
                'row_no' => $validated['row_no'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'is_active' => $validated['is_active'],
            ];

            if (is_string($validated['password'] ?? null) && $validated['password'] !== '') {
                $payload['password'] = $validated['password'];
            }

            $user->update($payload);
            $user->roles()->sync($validated['role_ids']);
            $logger->logModel('update', $user, ['email' => $user->email]);

            return $user->load('roles.permissions');
        });

        return $this->successResponse((new UserResource($updated))->resolve(), 'User updated.');
    }

    public function delete(DeleteUserRequest $request, string $id): JsonResponse
    {
        $user = User::query()->findOrFail($id);
        $this->lifecycle->softDelete($user);

        return $this->successResponse(message: 'User moved to trash.');
    }

    public function restore(RestoreUserRequest $request, string $id): JsonResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $this->lifecycle->restore($user);

        return $this->successResponse((new UserResource($user->load('roles.permissions')))->resolve(), 'User restored.');
    }

    public function destroy(DestroyUserRequest $request, string $id): JsonResponse
    {
        $user = User::withTrashed()->findOrFail($id);
        $this->lifecycle->forceDestroy($user);

        return $this->successResponse(message: 'User permanently deleted.');
    }

    public function bulkDelete(BulkDeleteUserRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkSoftDelete(User::class, $ids);

        return $this->successResponse(['count' => $count], 'Users moved to trash.');
    }

    public function bulkDestroy(BulkDestroyUserRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkForceDestroy(User::class, $ids);

        return $this->successResponse(['count' => $count], 'Users permanently deleted.');
    }

    public function reorder(ReorderUserRequest $request): JsonResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(User::class, $items);

        return $this->successResponse(message: 'Users reordered.');
    }
}
