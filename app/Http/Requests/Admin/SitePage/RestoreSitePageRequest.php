<?php

namespace App\Http\Requests\Admin\SitePage;

use App\Http\Requests\Concerns\BaseRestoreRequest;
use App\Models\SitePage;

class RestoreSitePageRequest extends BaseRestoreRequest
{
    protected function modelClass(): string
    {
        return SitePage::class;
    }

    protected function permissionAction(): string
    {
        return 'pages.restore';
    }
}
