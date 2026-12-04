<?php

namespace App\Http\Requests\Admin\Dealer;

use App\Http\Requests\Concerns\BaseBulkDestroyRequest;

class BulkDestroyDealerRequest extends BaseBulkDestroyRequest
{
    protected function tableName(): string
    {
        return 'dealers';
    }

    protected function permissionAction(): string
    {
        return 'dealers.bulk-destroy';
    }
}
