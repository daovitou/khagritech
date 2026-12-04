<?php

namespace App\Http\Requests\Admin\CaseStudy;

use App\Http\Requests\Concerns\BaseReorderRequest;

class ReorderCaseStudyRequest extends BaseReorderRequest
{
    protected function tableName(): string
    {
        return 'case_studies';
    }

    protected function permissionAction(): string
    {
        return 'case_studies.update';
    }
}
