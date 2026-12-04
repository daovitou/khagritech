<?php

namespace App\Http\Requests\Admin\User;

use App\Http\Requests\Concerns\BaseBulkDeleteRequest;
use App\Models\User;
use Illuminate\Validation\Validator;

class BulkDeleteUserRequest extends BaseBulkDeleteRequest
{
    protected function tableName(): string
    {
        return 'users';
    }

    protected function permissionAction(): string
    {
        return 'users.bulk-delete';
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $ids = $this->input('ids', []);
                if (! is_array($ids) || $ids === []) {
                    return;
                }

                if ($this->user() !== null && in_array($this->user()->id, $ids, true)) {
                    $validator->errors()->add('ids', 'You cannot delete your own account.');

                    return;
                }

                $remainingSuperAdmin = User::query()
                    ->whereNotIn('id', $ids)
                    ->where('is_active', true)
                    ->whereHas('roles', fn ($q) => $q->where('slug', 'super-admin'))
                    ->exists();

                if (! $remainingSuperAdmin) {
                    $validator->errors()->add('ids', 'At least one active Super Admin must remain.');
                }
            },
        ];
    }
}
