<?php

namespace App\Http\Requests\Admin\Inquiry;

use App\Http\Requests\Concerns\BaseReorderRequest;

class ReorderInquiryRequest extends BaseReorderRequest
{
    protected function tableName(): string
    {
        return 'inquiries';
    }

    protected function permissionAction(): string
    {
        return 'inquiries.update';
    }
}
