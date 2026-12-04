<?php

namespace App\Http\Requests\Admin\Category;

use App\Http\Requests\Concerns\BaseReorderRequest;

class ReorderCategoryRequest extends BaseReorderRequest
{
    protected function tableName(): string
    {
        return 'categories';
    }

    protected function permissionAction(): string
    {
        return 'categories.update';
    }
}
