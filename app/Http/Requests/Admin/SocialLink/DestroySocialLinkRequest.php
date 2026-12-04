<?php

namespace App\Http\Requests\Admin\SocialLink;

use App\Http\Requests\Concerns\BaseDestroyRequest;
use App\Models\SocialLink;

class DestroySocialLinkRequest extends BaseDestroyRequest
{
    protected function modelClass(): string
    {
        return SocialLink::class;
    }

    protected function permissionAction(): string
    {
        return 'social_links.destroy';
    }
}
