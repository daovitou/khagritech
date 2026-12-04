<?php

namespace App\Http\Requests\Admin\Product;

use App\Http\Requests\Concerns\BaseDestroyRequest;
use App\Models\Product;

class DestroyProductRequest extends BaseDestroyRequest
{
    protected function modelClass(): string
    {
        return Product::class;
    }

    protected function permissionAction(): string
    {
        return 'products.destroy';
    }
}
