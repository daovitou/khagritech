<?php

namespace App\Http\Requests\Admin\MediaAsset;

use App\Http\Requests\Concerns\BaseBulkDeleteRequest;

class BulkDeleteMediaAssetRequest extends BaseBulkDeleteRequest
{
    protected function tableName(): string
    {
        return 'media_assets';
    }

    protected function permissionAction(): string
    {
        return 'media.bulk-delete';
    }
}
