<?php

namespace App\Http\Requests\Admin\User;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $id = $this->route('id');
        $action = is_string($id) ? 'users.update' : 'users.create';

        return $user instanceof User && $user->allowsAbilityAndPermission($action);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');
        $isUpdate = is_string($id);

        return [
            'row_no' => ['required', 'integer', 'min:0', 'max:999999'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,30}$/'],
            'password' => [$isUpdate ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['required', 'boolean'],
            'role_ids' => ['required', 'array', 'min:1'],
            'role_ids.*' => ['required', 'uuid', Rule::exists('roles', 'id')->whereNull('deleted_at')],
        ];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $id = $this->route('id');
                if (! is_string($id)) {
                    return;
                }

                $target = User::query()->with('roles')->find($id);
                if (! $target instanceof User || ! $target->isSuperAdmin()) {
                    return;
                }

                $superAdminRoleId = Role::query()->where('slug', 'super-admin')->value('id');
                $otherSuperAdmins = User::query()
                    ->where('id', '!=', $target->id)
                    ->where('is_active', true)
                    ->whereHas('roles', fn ($q) => $q->where('slug', 'super-admin'))
                    ->exists();

                if ($otherSuperAdmins) {
                    return;
                }

                $roleIds = $this->input('role_ids', []);
                if (! $this->boolean('is_active')) {
                    $validator->errors()->add('is_active', 'Cannot deactivate the last active Super Admin.');
                }

                if (is_string($superAdminRoleId) && is_array($roleIds) && ! in_array($superAdminRoleId, $roleIds, true)) {
                    $validator->errors()->add('role_ids', 'Cannot remove Super Admin role from the last Super Admin.');
                }
            },
        ];
    }
}
