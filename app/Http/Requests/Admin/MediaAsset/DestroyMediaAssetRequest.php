<?php

namespace App\Http\Requests\Admin\MediaAsset;

use App\Http\Requests\Concerns\BaseDestroyRequest;
use App\Models\MediaAsset;

class DestroyMediaAssetRequest extends BaseDestroyRequest
{
    protected function modelClass(): string
    {
        return MediaAsset::class;
    }

    protected function permissionAction(): string
    {
        return 'media.destroy';
    }
}
