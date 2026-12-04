<?php

namespace App\Http\Requests\Admin\Dealer;

use App\Http\Requests\Concerns\BaseBulkDeleteRequest;

class BulkDeleteDealerRequest extends BaseBulkDeleteRequest
{
    protected function tableName(): string
    {
        return 'dealers';
    }

    protected function permissionAction(): string
    {
        return 'dealers.bulk-delete';
    }
}
