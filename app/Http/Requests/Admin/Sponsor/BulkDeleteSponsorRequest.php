<?php

namespace App\Http\Requests\Admin\Sponsor;

use App\Http\Requests\Concerns\BaseBulkDeleteRequest;

class BulkDeleteSponsorRequest extends BaseBulkDeleteRequest
{
    protected function tableName(): string
    {
        return 'sponsors';
    }

    protected function permissionAction(): string
    {
        return 'sponsors.bulk-delete';
    }
}
