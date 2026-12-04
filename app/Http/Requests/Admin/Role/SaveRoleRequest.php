<?php

namespace App\Http\Requests\Admin\Role;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $id = $this->route('id');
        $action = is_string($id) ? 'roles.update' : 'roles.create';

        return $user instanceof User && $user->allowsAbilityAndPermission($action);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'row_no' => ['required', 'integer', 'min:0', 'max:999999'],
            'name' => ['required', 'string', 'max:120', Rule::unique('roles', 'name')->ignore($id)],
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9\-]+$/', Rule::unique('roles', 'slug')->ignore($id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'permission_ids' => ['required', 'array', 'min:1'],
            'permission_ids.*' => ['required', 'uuid', Rule::exists('permissions', 'id')->whereNull('deleted_at')],
        ];
    }
}
