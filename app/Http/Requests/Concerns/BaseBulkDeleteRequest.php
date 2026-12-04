<?php

namespace App\Http\Requests\Concerns;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseBulkDeleteRequest extends FormRequest
{
    abstract protected function tableName(): string;

    abstract protected function permissionAction(): string;

    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User && $user->allowsAbilityAndPermission($this->permissionAction());
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => [
                'required',
                'uuid',
                Rule::exists($this->tableName(), 'id')->whereNull('deleted_at'),
            ],
        ];
    }
}
