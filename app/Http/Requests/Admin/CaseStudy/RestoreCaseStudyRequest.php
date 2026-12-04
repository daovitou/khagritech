<?php

namespace App\Http\Requests\Admin\CaseStudy;

use App\Http\Requests\Concerns\BaseRestoreRequest;
use App\Models\CaseStudy;

class RestoreCaseStudyRequest extends BaseRestoreRequest
{
    protected function modelClass(): string
    {
        return CaseStudy::class;
    }

    protected function permissionAction(): string
    {
        return 'case_studies.restore';
    }
}
