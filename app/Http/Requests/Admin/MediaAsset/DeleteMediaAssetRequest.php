<?php

namespace App\Http\Requests\Admin\MediaAsset;

use App\Http\Requests\Concerns\BaseDeleteRequest;
use App\Models\MediaAsset;

class DeleteMediaAssetRequest extends BaseDeleteRequest
{
    protected function modelClass(): string
    {
        return MediaAsset::class;
    }

    protected function permissionAction(): string
    {
        return 'media.delete';
    }
}
