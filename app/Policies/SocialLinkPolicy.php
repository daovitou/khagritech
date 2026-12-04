<?php

namespace App\Policies;

class SocialLinkPolicy extends BaseModulePolicy
{
    protected function module(): string
    {
        return 'social_links';
    }
}
