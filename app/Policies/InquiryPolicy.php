<?php

namespace App\Policies;

class InquiryPolicy extends BaseModulePolicy
{
    protected function module(): string
    {
        return 'inquiries';
    }
}
