<?php

namespace App\Http\Requests\Admin\Role;

use App\Http\Requests\Concerns\BaseDestroyRequest;
use App\Models\Role;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Validator;

class DestroyRoleRequest extends BaseDestroyRequest
{
    protected function modelClass(): string
    {
        return Role::class;
    }

    protected function permissionAction(): string
    {
        return 'roles.destroy';
    }

    protected function validateReferentialSafety(Model $record, Validator $validator): void
    {
        if ($record instanceof Role && $record->is_system) {
            $validator->errors()->add('id', 'System roles cannot be permanently deleted.');
        }
    }
}
