<?php

namespace App\Http\Requests\Admin\Product;

use App\Http\Requests\Concerns\BaseBulkDestroyRequest;

class BulkDestroyProductRequest extends BaseBulkDestroyRequest
{
    protected function tableName(): string
    {
        return 'products';
    }

    protected function permissionAction(): string
    {
        return 'products.bulk-destroy';
    }
}
