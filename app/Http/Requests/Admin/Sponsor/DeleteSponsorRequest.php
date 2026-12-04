<?php

namespace App\Http\Requests\Admin\Sponsor;

use App\Http\Requests\Concerns\BaseDeleteRequest;
use App\Models\Sponsor;

class DeleteSponsorRequest extends BaseDeleteRequest
{
    protected function modelClass(): string
    {
        return Sponsor::class;
    }

    protected function permissionAction(): string
    {
        return 'sponsors.delete';
    }
}
