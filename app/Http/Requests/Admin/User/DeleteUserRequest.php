<?php

namespace App\Http\Requests\Admin\User;

use App\Http\Requests\Concerns\BaseDeleteRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Validator;

class DeleteUserRequest extends BaseDeleteRequest
{
    protected function modelClass(): string
    {
        return User::class;
    }

    protected function permissionAction(): string
    {
        return 'users.delete';
    }

    protected function validateCanDelete(Model $record, Validator $validator): void
    {
        if (! $record instanceof User) {
            return;
        }

        if ($this->user()?->id === $record->id) {
            $validator->errors()->add('id', 'You cannot delete your own account.');

            return;
        }

        if ($record->isSuperAdmin()) {
            $otherSuperAdmin = User::query()
                ->where('id', '!=', $record->id)
                ->where('is_active', true)
                ->whereHas('roles', fn ($q) => $q->where('slug', 'super-admin'))
                ->exists();

            if (! $otherSuperAdmin) {
                $validator->errors()->add('id', 'Cannot delete the last active Super Admin.');
            }
        }
    }
}
