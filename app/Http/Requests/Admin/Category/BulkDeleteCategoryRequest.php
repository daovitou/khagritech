<?php

namespace App\Http\Requests\Admin\Category;

use App\Http\Requests\Concerns\BaseBulkDeleteRequest;

class BulkDeleteCategoryRequest extends BaseBulkDeleteRequest
{
    protected function tableName(): string
    {
        return 'categories';
    }

    protected function permissionAction(): string
    {
        return 'categories.bulk-delete';
    }
}
