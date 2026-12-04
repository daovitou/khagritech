<?php

namespace App\Http\Requests\Admin\Product;

use App\Http\Requests\Concerns\BaseDeleteRequest;
use App\Models\Product;

class DeleteProductRequest extends BaseDeleteRequest
{
    protected function modelClass(): string
    {
        return Product::class;
    }

    protected function permissionAction(): string
    {
        return 'products.delete';
    }
}
