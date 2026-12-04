<?php

namespace App\Http\Requests\Admin\Crop;

use App\Http\Requests\Concerns\BaseRestoreRequest;
use App\Models\Crop;

class RestoreCropRequest extends BaseRestoreRequest
{
    protected function modelClass(): string
    {
        return Crop::class;
    }

    protected function permissionAction(): string
    {
        return 'crops.restore';
    }
}
