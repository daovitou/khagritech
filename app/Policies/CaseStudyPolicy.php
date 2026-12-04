<?php

namespace App\Policies;

class CaseStudyPolicy extends BaseModulePolicy
{
    protected function module(): string
    {
        return 'case_studies';
    }
}
