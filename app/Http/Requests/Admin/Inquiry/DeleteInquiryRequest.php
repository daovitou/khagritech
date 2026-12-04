<?php

namespace App\Http\Requests\Admin\Inquiry;

use App\Http\Requests\Concerns\BaseDeleteRequest;
use App\Models\Inquiry;

class DeleteInquiryRequest extends BaseDeleteRequest
{
    protected function modelClass(): string
    {
        return Inquiry::class;
    }

    protected function permissionAction(): string
    {
        return 'inquiries.delete';
    }
}
