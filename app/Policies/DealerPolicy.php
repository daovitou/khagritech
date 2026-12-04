<?php

namespace App\Policies;

class DealerPolicy extends BaseModulePolicy
{
    protected function module(): string
    {
        return 'dealers';
    }
}
