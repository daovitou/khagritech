<?php

namespace App\Http\Requests\Admin\CaseStudy;

use App\Http\Requests\Concerns\BaseBulkDestroyRequest;

class BulkDestroyCaseStudyRequest extends BaseBulkDestroyRequest
{
    protected function tableName(): string
    {
        return 'case_studies';
    }

    protected function permissionAction(): string
    {
        return 'case_studies.bulk-destroy';
    }
}
