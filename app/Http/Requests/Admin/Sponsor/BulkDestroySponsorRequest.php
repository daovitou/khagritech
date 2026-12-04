<?php

namespace App\Http\Requests\Admin\Sponsor;

use App\Http\Requests\Concerns\BaseBulkDestroyRequest;

class BulkDestroySponsorRequest extends BaseBulkDestroyRequest
{
    protected function tableName(): string
    {
        return 'sponsors';
    }

    protected function permissionAction(): string
    {
        return 'sponsors.bulk-destroy';
    }
}
