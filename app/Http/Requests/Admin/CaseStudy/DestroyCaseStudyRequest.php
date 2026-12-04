<?php

namespace App\Http\Requests\Admin\CaseStudy;

use App\Http\Requests\Concerns\BaseDestroyRequest;
use App\Models\CaseStudy;

class DestroyCaseStudyRequest extends BaseDestroyRequest
{
    protected function modelClass(): string
    {
        return CaseStudy::class;
    }

    protected function permissionAction(): string
    {
        return 'case_studies.destroy';
    }
}
