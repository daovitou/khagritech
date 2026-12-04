<?php

namespace App\Http\Requests\Admin\Dealer;

use App\Http\Requests\Concerns\BaseDestroyRequest;
use App\Models\Dealer;

class DestroyDealerRequest extends BaseDestroyRequest
{
    protected function modelClass(): string
    {
        return Dealer::class;
    }

    protected function permissionAction(): string
    {
        return 'dealers.destroy';
    }
}
