<?php

namespace App\Http\Requests\Admin\Category;

use App\Http\Requests\Concerns\BaseDestroyRequest;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Validator;

class DestroyCategoryRequest extends BaseDestroyRequest
{
    protected function modelClass(): string
    {
        return Category::class;
    }

    protected function permissionAction(): string
    {
        return 'categories.destroy';
    }

    protected function validateReferentialSafety(Model $record, Validator $validator): void
    {
        if ($record instanceof Category && $record->products()->withTrashed()->exists()) {
            $validator->errors()->add('id', 'Cannot permanently delete category while products still reference it.');
        }
    }
}
