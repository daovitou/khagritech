<?php

namespace App\Policies;

class ActivityLogPolicy extends BaseModulePolicy
{
    protected function module(): string
    {
        return 'activity_logs';
    }
}
