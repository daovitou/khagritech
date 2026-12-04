<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

abstract class BaseModulePolicy
{
    abstract protected function module(): string;

    protected function check(User $user, string $action): bool
    {
        return $user->allowsAbilityAndPermission($this->module().'.'.$action);
    }

    public function viewAny(User $user): bool
    {
        return $this->check($user, 'view');
    }

    public function view(User $user, Model $model): bool
    {
        return $this->check($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->check($user, 'create');
    }

    public function update(User $user, Model $model): bool
    {
        return $this->check($user, 'update');
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->check($user, 'delete');
    }

    public function restore(User $user, Model $model): bool
    {
        return $this->check($user, 'restore');
    }

    public function forceDelete(User $user, Model $model): bool
    {
        return $this->check($user, 'destroy');
    }

    public function bulkDelete(User $user): bool
    {
        return $this->check($user, 'bulk-delete');
    }

    public function bulkDestroy(User $user): bool
    {
        return $this->check($user, 'bulk-destroy');
    }
}
