<?php

namespace App\Http\Requests\Admin\Category;

use App\Http\Requests\Concerns\BaseRestoreRequest;
use App\Models\Category;

class RestoreCategoryRequest extends BaseRestoreRequest
{
    protected function modelClass(): string
    {
        return Category::class;
    }

    protected function permissionAction(): string
    {
        return 'categories.restore';
    }
}
