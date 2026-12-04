<?php

namespace App\Http\Requests\Admin\Crop;

use App\Http\Requests\Concerns\BaseBulkDeleteRequest;

class BulkDeleteCropRequest extends BaseBulkDeleteRequest
{
    protected function tableName(): string
    {
        return 'crops';
    }

    protected function permissionAction(): string
    {
        return 'crops.bulk-delete';
    }
}
