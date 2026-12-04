<?php

namespace App\Http\Requests\Admin\Dealer;

use App\Http\Requests\Concerns\BaseRestoreRequest;
use App\Models\Dealer;

class RestoreDealerRequest extends BaseRestoreRequest
{
    protected function modelClass(): string
    {
        return Dealer::class;
    }

    protected function permissionAction(): string
    {
        return 'dealers.restore';
    }
}
