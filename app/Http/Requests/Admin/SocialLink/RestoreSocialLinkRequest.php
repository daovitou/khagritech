<?php

namespace App\Http\Requests\Admin\SocialLink;

use App\Http\Requests\Concerns\BaseRestoreRequest;
use App\Models\SocialLink;

class RestoreSocialLinkRequest extends BaseRestoreRequest
{
    protected function modelClass(): string
    {
        return SocialLink::class;
    }

    protected function permissionAction(): string
    {
        return 'social_links.restore';
    }
}
