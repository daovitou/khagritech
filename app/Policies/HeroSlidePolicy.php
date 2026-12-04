<?php

namespace App\Policies;

class HeroSlidePolicy extends BaseModulePolicy
{
    protected function module(): string
    {
        return 'slides';
    }
}
