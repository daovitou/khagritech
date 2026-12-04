<?php

namespace App\Http\Requests\Admin\SitePage;

use App\Http\Requests\Concerns\BaseReorderRequest;

class ReorderSitePageRequest extends BaseReorderRequest
{
    protected function tableName(): string
    {
        return 'site_pages';
    }

    protected function permissionAction(): string
    {
        return 'pages.update';
    }
}
