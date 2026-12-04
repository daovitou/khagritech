<?php

namespace App\Http\Requests\Admin\User;

use App\Http\Requests\Concerns\BaseReorderRequest;

class ReorderUserRequest extends BaseReorderRequest
{
    protected function tableName(): string
    {
        return 'users';
    }

    protected function permissionAction(): string
    {
        return 'users.update';
    }
}
