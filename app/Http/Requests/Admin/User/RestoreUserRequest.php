<?php

namespace App\Http\Requests\Admin\User;

use App\Http\Requests\Concerns\BaseRestoreRequest;
use App\Models\User;

class RestoreUserRequest extends BaseRestoreRequest
{
    protected function modelClass(): string
    {
        return User::class;
    }

    protected function permissionAction(): string
    {
        return 'users.restore';
    }
}
