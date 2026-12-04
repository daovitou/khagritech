<?php

namespace App\Http\Requests\Admin\Sponsor;

use App\Http\Requests\Concerns\BaseReorderRequest;

class ReorderSponsorRequest extends BaseReorderRequest
{
    protected function tableName(): string
    {
        return 'sponsors';
    }

    protected function permissionAction(): string
    {
        return 'sponsors.update';
    }
}
