<?php

namespace App\Http\Requests\Admin\Sponsor;

use App\Http\Requests\Concerns\BaseDestroyRequest;
use App\Models\Sponsor;

class DestroySponsorRequest extends BaseDestroyRequest
{
    protected function modelClass(): string
    {
        return Sponsor::class;
    }

    protected function permissionAction(): string
    {
        return 'sponsors.destroy';
    }
}
