<?php

namespace App\Http\Requests\Admin\MediaAsset;

use App\Http\Requests\Concerns\BaseRestoreRequest;
use App\Models\MediaAsset;

class RestoreMediaAssetRequest extends BaseRestoreRequest
{
    protected function modelClass(): string
    {
        return MediaAsset::class;
    }

    protected function permissionAction(): string
    {
        return 'media.restore';
    }
}
