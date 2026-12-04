<?php

namespace App\Http\Requests\Admin\Sponsor;

use App\Http\Requests\Concerns\BaseRestoreRequest;
use App\Models\Sponsor;

class RestoreSponsorRequest extends BaseRestoreRequest
{
    protected function modelClass(): string
    {
        return Sponsor::class;
    }

    protected function permissionAction(): string
    {
        return 'sponsors.restore';
    }
}
