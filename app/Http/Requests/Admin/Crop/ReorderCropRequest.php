<?php

namespace App\Http\Requests\Admin\Crop;

use App\Http\Requests\Concerns\BaseReorderRequest;

class ReorderCropRequest extends BaseReorderRequest
{
    protected function tableName(): string
    {
        return 'crops';
    }

    protected function permissionAction(): string
    {
        return 'crops.update';
    }
}
