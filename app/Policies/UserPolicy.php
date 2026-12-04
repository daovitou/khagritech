<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class UserPolicy extends BaseModulePolicy
{
    protected function module(): string
    {
        return 'users';
    }

    public function delete(User $user, Model $model): bool
    {
        if ($model instanceof User && $model->id === $user->id) {
            return false;
        }

        return parent::delete($user, $model);
    }

    public function forceDelete(User $user, Model $model): bool
    {
        if ($model instanceof User && $model->id === $user->id) {
            return false;
        }

        return parent::forceDelete($user, $model);
    }
}
