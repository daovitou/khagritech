<?php

namespace App\Http\Requests\Admin\CaseStudy;

use App\Http\Requests\Concerns\BaseBulkDeleteRequest;

class BulkDeleteCaseStudyRequest extends BaseBulkDeleteRequest
{
    protected function tableName(): string
    {
        return 'case_studies';
    }

    protected function permissionAction(): string
    {
        return 'case_studies.bulk-delete';
    }
}
