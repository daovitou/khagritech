<?php

namespace App\Http\Requests\Admin\Role;

use App\Http\Requests\Concerns\BaseRestoreRequest;
use App\Models\Role;

class RestoreRoleRequest extends BaseRestoreRequest
{
    protected function modelClass(): string
    {
        return Role::class;
    }

    protected function permissionAction(): string
    {
        return 'roles.restore';
    }
}
