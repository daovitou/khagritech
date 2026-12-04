<?php

namespace App\Http\Requests\Admin\SocialLink;

use App\Http\Requests\Concerns\BaseBulkDeleteRequest;

class BulkDeleteSocialLinkRequest extends BaseBulkDeleteRequest
{
    protected function tableName(): string
    {
        return 'social_links';
    }

    protected function permissionAction(): string
    {
        return 'social_links.bulk-delete';
    }
}
