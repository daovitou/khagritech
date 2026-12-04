<?php

namespace App\Http\Requests\Admin\SocialLink;

use App\Http\Requests\Concerns\BaseDeleteRequest;
use App\Models\SocialLink;

class DeleteSocialLinkRequest extends BaseDeleteRequest
{
    protected function modelClass(): string
    {
        return SocialLink::class;
    }

    protected function permissionAction(): string
    {
        return 'social_links.delete';
    }
}
