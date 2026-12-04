<?php

namespace App\Policies;

class CropPolicy extends BaseModulePolicy
{
    protected function module(): string
    {
        return 'crops';
    }
}
