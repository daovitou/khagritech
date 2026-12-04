<?php

namespace App\Http\Requests\Admin\Role;

use App\Http\Requests\Concerns\BaseReorderRequest;

class ReorderRoleRequest extends BaseReorderRequest
{
    protected function tableName(): string
    {
        return 'roles';
    }

    protected function permissionAction(): string
    {
        return 'roles.update';
    }
}
