<?php

namespace App\Http\Requests\Admin\Dealer;

use App\Http\Requests\Concerns\BaseReorderRequest;

class ReorderDealerRequest extends BaseReorderRequest
{
    protected function tableName(): string
    {
        return 'dealers';
    }

    protected function permissionAction(): string
    {
        return 'dealers.update';
    }
}
