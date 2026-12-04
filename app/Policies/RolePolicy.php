<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class RolePolicy extends BaseModulePolicy
{
    protected function module(): string
    {
        return 'roles';
    }

    public function delete(User $user, Model $model): bool
    {
        if ($model instanceof Role && $model->is_system) {
            return false;
        }

        return parent::delete($user, $model);
    }

    public function forceDelete(User $user, Model $model): bool
    {
        if ($model instanceof Role && $model->is_system) {
            return false;
        }

        return parent::forceDelete($user, $model);
    }
}
