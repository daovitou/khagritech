<?php

namespace App\Http\Requests\Admin\Product;

use App\Http\Requests\Concerns\BaseRestoreRequest;
use App\Models\Product;

class RestoreProductRequest extends BaseRestoreRequest
{
    protected function modelClass(): string
    {
        return Product::class;
    }

    protected function permissionAction(): string
    {
        return 'products.restore';
    }
}
