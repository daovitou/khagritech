<?php

namespace App\Policies;

class MediaAssetPolicy extends BaseModulePolicy
{
    protected function module(): string
    {
        return 'media';
    }
}
