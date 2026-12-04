<?php

namespace App\Http\Requests\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

abstract class BaseDeleteRequest extends FormRequest
{
    /**
     * @return class-string<Model>
     */
    abstract protected function modelClass(): string;

    abstract protected function permissionAction(): string;

    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user instanceof User) {
            return false;
        }

        $record = $this->resolveTargetRecord();
        if ($record !== null) {
            return $user->allowsAbilityAndPermission($this->permissionAction())
                && $user->can('delete', $record);
        }

        return $user->allowsAbilityAndPermission($this->permissionAction());
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $record = $this->resolveTargetRecord();
                if ($record === null) {
                    $validator->errors()->add('id', __('validation.exists', ['attribute' => 'record']));

                    return;
                }

                if (method_exists($record, 'trashed') && $record->trashed()) {
                    $validator->errors()->add('id', 'This record is already in Trash.');

                    return;
                }

                $this->validateCanDelete($record, $validator);
            },
        ];
    }

    protected function resolveTargetRecord(): ?Model
    {
        $param = $this->route('id') ?? $this->route('record');
        if ($param instanceof Model) {
            return $param;
        }

        if (! is_string($param) || ! preg_match('/^[0-9a-fA-F-]{36}$/', $param)) {
            return null;
        }

        $modelClass = $this->modelClass();
        if (in_array(SoftDeletes::class, class_uses_recursive($modelClass), true)) {
            return $modelClass::query()->withoutGlobalScope(SoftDeletingScope::class)->find($param);
        }

        return $modelClass::query()->find($param);
    }

    protected function validateCanDelete(Model $record, Validator $validator): void
    {
        // Subclasses can add state/referential checks.
    }
}
