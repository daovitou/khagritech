<?php

namespace App\Http\Requests\Admin\SocialLink;

use App\Http\Requests\Concerns\BaseBulkDestroyRequest;

class BulkDestroySocialLinkRequest extends BaseBulkDestroyRequest
{
    protected function tableName(): string
    {
        return 'social_links';
    }

    protected function permissionAction(): string
    {
        return 'social_links.bulk-destroy';
    }
}
