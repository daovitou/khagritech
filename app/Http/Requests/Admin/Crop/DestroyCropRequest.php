<?php

namespace App\Http\Requests\Admin\Crop;

use App\Http\Requests\Concerns\BaseDestroyRequest;
use App\Models\Crop;

class DestroyCropRequest extends BaseDestroyRequest
{
    protected function modelClass(): string
    {
        return Crop::class;
    }

    protected function permissionAction(): string
    {
        return 'crops.destroy';
    }
}
