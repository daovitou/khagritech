<?php

namespace App\Http\Requests\Admin\CaseStudy;

use App\Http\Requests\Concerns\BaseDeleteRequest;
use App\Models\CaseStudy;

class DeleteCaseStudyRequest extends BaseDeleteRequest
{
    protected function modelClass(): string
    {
        return CaseStudy::class;
    }

    protected function permissionAction(): string
    {
        return 'case_studies.delete';
    }
}
