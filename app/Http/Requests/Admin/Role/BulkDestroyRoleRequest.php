<?php

namespace App\Http\Requests\Admin\Role;

use App\Http\Requests\Concerns\BaseBulkDestroyRequest;
use App\Models\Role;
use Illuminate\Validation\Validator;

class BulkDestroyRoleRequest extends BaseBulkDestroyRequest
{
    protected function tableName(): string
    {
        return 'roles';
    }

    protected function permissionAction(): string
    {
        return 'roles.bulk-destroy';
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $ids = $this->input('ids', []);
                if (is_array($ids) && $ids !== [] && Role::withTrashed()->whereIn('id', $ids)->where('is_system', true)->exists()) {
                    $validator->errors()->add('ids', 'System roles cannot be permanently deleted.');
                }
            },
        ];
    }
}
