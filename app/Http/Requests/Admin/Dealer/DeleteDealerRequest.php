<?php

namespace App\Http\Requests\Admin\Dealer;

use App\Http\Requests\Concerns\BaseDeleteRequest;
use App\Models\Dealer;

class DeleteDealerRequest extends BaseDeleteRequest
{
    protected function modelClass(): string
    {
        return Dealer::class;
    }

    protected function permissionAction(): string
    {
        return 'dealers.delete';
    }
}
