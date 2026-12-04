<?php

namespace App\Http\Requests\Admin\SocialLink;

use App\Http\Requests\Concerns\BaseReorderRequest;

class ReorderSocialLinkRequest extends BaseReorderRequest
{
    protected function tableName(): string
    {
        return 'social_links';
    }

    protected function permissionAction(): string
    {
        return 'social_links.update';
    }
}
