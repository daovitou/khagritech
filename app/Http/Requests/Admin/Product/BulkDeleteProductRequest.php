<?php

namespace App\Http\Requests\Admin\Product;

use App\Http\Requests\Concerns\BaseBulkDeleteRequest;

class BulkDeleteProductRequest extends BaseBulkDeleteRequest
{
    protected function tableName(): string
    {
        return 'products';
    }

    protected function permissionAction(): string
    {
        return 'products.bulk-delete';
    }
}
