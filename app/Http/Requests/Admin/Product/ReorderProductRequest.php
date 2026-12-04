<?php

namespace App\Http\Requests\Admin\Product;

use App\Http\Requests\Concerns\BaseReorderRequest;

class ReorderProductRequest extends BaseReorderRequest
{
    protected function tableName(): string
    {
        return 'products';
    }

    protected function permissionAction(): string
    {
        return 'products.update';
    }
}
