<?php

namespace App\Policies;

class SponsorPolicy extends BaseModulePolicy
{
    protected function module(): string
    {
        return 'sponsors';
    }
}
