<?php

namespace App\Http\Requests\Concerns;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseReorderRequest extends FormRequest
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
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'uuid', Rule::exists($this->tableName(), 'id')],
            'items.*.row_no' => ['required', 'integer', 'min:0', 'max:999999'],
        ];
    }
}
