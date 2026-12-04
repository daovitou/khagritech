<?php

namespace App\Http\Requests\Admin\Category;

use App\Http\Requests\Concerns\BaseDeleteRequest;
use App\Models\Category;

class DeleteCategoryRequest extends BaseDeleteRequest
{
    protected function modelClass(): string
    {
        return Category::class;
    }

    protected function permissionAction(): string
    {
        return 'categories.delete';
    }
}
