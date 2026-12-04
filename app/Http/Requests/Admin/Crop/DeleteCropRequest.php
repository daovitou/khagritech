<?php

namespace App\Http\Requests\Admin\Crop;

use App\Http\Requests\Concerns\BaseDeleteRequest;
use App\Models\Crop;

class DeleteCropRequest extends BaseDeleteRequest
{
    protected function modelClass(): string
    {
        return Crop::class;
    }

    protected function permissionAction(): string
    {
        return 'crops.delete';
    }
}
