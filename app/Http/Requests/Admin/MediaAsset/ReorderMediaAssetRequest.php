<?php

namespace App\Http\Requests\Admin\MediaAsset;

use App\Http\Requests\Concerns\BaseReorderRequest;

class ReorderMediaAssetRequest extends BaseReorderRequest
{
    protected function tableName(): string
    {
        return 'media_assets';
    }

    protected function permissionAction(): string
    {
        return 'media.update';
    }
}
