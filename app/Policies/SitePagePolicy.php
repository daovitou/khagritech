<?php

namespace App\Policies;

use App\Models\SitePage;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class SitePagePolicy extends BaseModulePolicy
{
    protected function module(): string
    {
        return 'pages';
    }

    public function delete(User $user, Model $model): bool
    {
        if ($model instanceof SitePage && $model->is_system) {
            return false;
        }

        return parent::delete($user, $model);
    }

    public function forceDelete(User $user, Model $model): bool
    {
        if ($model instanceof SitePage && $model->is_system) {
            return false;
        }

        return parent::forceDelete($user, $model);
    }
}
