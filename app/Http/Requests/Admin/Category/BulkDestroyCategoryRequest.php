<?php

namespace App\Http\Requests\Admin\Category;

use App\Http\Requests\Concerns\BaseBulkDestroyRequest;
use App\Models\Product;
use Illuminate\Validation\Validator;

class BulkDestroyCategoryRequest extends BaseBulkDestroyRequest
{
    protected function tableName(): string
    {
        return 'categories';
    }

    protected function permissionAction(): string
    {
        return 'categories.bulk-destroy';
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $ids = $this->input('ids', []);
                if (is_array($ids) && $ids !== [] && Product::withTrashed()->whereIn('category_id', $ids)->exists()) {
                    $validator->errors()->add('ids', 'One or more selected categories are referenced by products.');
                }
            },
        ];
    }
}
