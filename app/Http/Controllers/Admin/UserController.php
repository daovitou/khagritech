<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\User\BulkDeleteUserRequest;
use App\Http\Requests\Admin\User\BulkDestroyUserRequest;
use App\Http\Requests\Admin\User\DeleteUserRequest;
use App\Http\Requests\Admin\User\DestroyUserRequest;
use App\Http\Requests\Admin\User\ReorderUserRequest;
use App\Http\Requests\Admin\User\RestoreUserRequest;
use App\Http\Requests\Admin\User\StoreUserRequest;
use App\Http\Requests\Admin\User\UpdateUserRequest;
use App\Http\Resources\RoleResource;
use App\Http\Resources\UserResource;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->authorizeView($request, User::class);

        $query = $this->applyTrashedFilter(
            User::query()->with(['roles.permissions', 'avatar']),
            $request,
        );
        $this->applySort($query, $request, ['row_no', 'name', 'email', 'is_active']);

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('name', $like)->orWhereLike('email', $like);
            });
        }

        return Inertia::render('Admin/Users/Index', [
            'users' => $this->paginatedPayload($query->paginate(12)->withQueryString(), UserResource::class),
            'roles' => RoleResource::collection(Role::query()->with('permissions')->ordered()->get())->resolve(),
            'filters' => [
                'search' => $search,
                'trashed' => $request->string('trashed', 'without')->toString(),
                'sort' => $request->string('sort')->toString(),
                'dir' => $request->string('dir')->toString(),
            ],
            'trashedCount' => User::onlyTrashed()->count(),
        ]);
    }

    public function store(StoreUserRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $logger): void {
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
        });

        return back()->with('success', 'User created successfully.');
    }

    public function update(UpdateUserRequest $request, string $id, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();
        $user = User::withTrashed()->findOrFail($id);

        DB::transaction(function () use ($user, $validated, $logger): void {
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
        });

        return back()->with('success', 'User updated successfully.');
    }

    public function delete(DeleteUserRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->softDelete(User::query()->findOrFail($id));

        return back()->with('success', 'User moved to Trash.');
    }

    public function restore(RestoreUserRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->restore(User::onlyTrashed()->findOrFail($id));

        return back()->with('success', 'User restored.');
    }

    public function destroy(DestroyUserRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->forceDestroy(User::withTrashed()->findOrFail($id));

        return back()->with('success', 'User permanently deleted.');
    }

    public function bulkDelete(BulkDeleteUserRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkSoftDelete(User::class, $ids);

        return back()->with('success', 'Selected users moved to Trash.');
    }

    public function bulkDestroy(BulkDestroyUserRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkForceDestroy(User::class, $ids);

        return back()->with('success', 'Selected users permanently deleted.');
    }

    public function reorder(ReorderUserRequest $request): RedirectResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(User::class, $items);

        return back()->with('success', 'User order updated.');
    }

    public function resetTwoFactor(Request $request, string $id, ActivityLogger $logger): RedirectResponse
    {
        $actor = $request->user();
        abort_unless($actor instanceof User && $actor->isSuperAdmin(), 403);

        $user = User::withTrashed()->findOrFail($id);
        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        $logger->logModel('reset-two-factor', $user, ['email' => $user->email], $actor);

        return back()->with('success', 'Two-factor authentication has been reset for '.$user->name.'.');
    }
}
