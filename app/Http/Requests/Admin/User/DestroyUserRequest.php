<?php

namespace App\Http\Requests\Admin\User;

use App\Http\Requests\Concerns\BaseDestroyRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Validator;

class DestroyUserRequest extends BaseDestroyRequest
{
    protected function modelClass(): string
    {
        return User::class;
    }

    protected function permissionAction(): string
    {
        return 'users.destroy';
    }

    protected function validateReferentialSafety(Model $record, Validator $validator): void
    {
        if (! $record instanceof User) {
            return;
        }

        if ($this->user()?->id === $record->id) {
            $validator->errors()->add('id', 'You cannot permanently delete your own account.');

            return;
        }

        if ($record->isSuperAdmin()) {
            $otherSuperAdmin = User::query()
                ->where('id', '!=', $record->id)
                ->where('is_active', true)
                ->whereHas('roles', fn ($q) => $q->where('slug', 'super-admin'))
                ->exists();

            if (! $otherSuperAdmin) {
                $validator->errors()->add('id', 'Cannot permanently delete the last active Super Admin.');
            }
        }
    }
}
