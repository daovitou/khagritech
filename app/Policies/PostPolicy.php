<?php

namespace App\Policies;

class PostPolicy extends BaseModulePolicy
{
    protected function module(): string
    {
        return 'posts';
    }
}
