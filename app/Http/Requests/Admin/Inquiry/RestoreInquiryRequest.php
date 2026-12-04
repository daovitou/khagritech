<?php

namespace App\Http\Requests\Admin\Inquiry;

use App\Http\Requests\Concerns\BaseRestoreRequest;
use App\Models\Inquiry;

class RestoreInquiryRequest extends BaseRestoreRequest
{
    protected function modelClass(): string
    {
        return Inquiry::class;
    }

    protected function permissionAction(): string
    {
        return 'inquiries.restore';
    }
}
