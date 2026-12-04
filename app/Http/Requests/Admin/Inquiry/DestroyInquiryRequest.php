<?php

namespace App\Http\Requests\Admin\Inquiry;

use App\Http\Requests\Concerns\BaseDestroyRequest;
use App\Models\Inquiry;

class DestroyInquiryRequest extends BaseDestroyRequest
{
    protected function modelClass(): string
    {
        return Inquiry::class;
    }

    protected function permissionAction(): string
    {
        return 'inquiries.destroy';
    }
}
