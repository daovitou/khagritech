<?php

namespace App\Policies;

class CategoryPolicy extends BaseModulePolicy
{
    protected function module(): string
    {
        return 'categories';
    }
}
