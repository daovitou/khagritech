<?php

namespace App\Policies;

class ProductPolicy extends BaseModulePolicy
{
    protected function module(): string
    {
        return 'products';
    }
}
