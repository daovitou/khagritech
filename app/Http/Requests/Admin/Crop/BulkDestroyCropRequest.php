<?php

namespace App\Http\Requests\Admin\Crop;

use App\Http\Requests\Concerns\BaseBulkDestroyRequest;

class BulkDestroyCropRequest extends BaseBulkDestroyRequest
{
    protected function tableName(): string
    {
        return 'crops';
    }

    protected function permissionAction(): string
    {
        return 'crops.bulk-destroy';
    }
}
