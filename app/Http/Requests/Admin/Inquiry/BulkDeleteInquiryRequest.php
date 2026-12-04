<?php

namespace App\Http\Requests\Admin\Inquiry;

use App\Http\Requests\Concerns\BaseBulkDeleteRequest;

class BulkDeleteInquiryRequest extends BaseBulkDeleteRequest
{
    protected function tableName(): string
    {
        return 'inquiries';
    }

    protected function permissionAction(): string
    {
        return 'inquiries.bulk-delete';
    }
}
