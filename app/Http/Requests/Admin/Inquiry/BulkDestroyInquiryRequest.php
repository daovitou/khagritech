<?php

namespace App\Http\Requests\Admin\Inquiry;

use App\Http\Requests\Concerns\BaseBulkDestroyRequest;

class BulkDestroyInquiryRequest extends BaseBulkDestroyRequest
{
    protected function tableName(): string
    {
        return 'inquiries';
    }

    protected function permissionAction(): string
    {
        return 'inquiries.bulk-destroy';
    }
}
