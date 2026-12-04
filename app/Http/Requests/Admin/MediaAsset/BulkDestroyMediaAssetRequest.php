<?php

namespace App\Http\Requests\Admin\MediaAsset;

use App\Http\Requests\Concerns\BaseBulkDestroyRequest;

class BulkDestroyMediaAssetRequest extends BaseBulkDestroyRequest
{
    protected function tableName(): string
    {
        return 'media_assets';
    }

    protected function permissionAction(): string
    {
        return 'media.bulk-destroy';
    }
}
