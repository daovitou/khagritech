<?php

namespace App\Http\Requests\Admin\Post;

use App\Http\Requests\Concerns\BaseBulkDeleteRequest;

class BulkDeletePostRequest extends BaseBulkDeleteRequest
{
    protected function tableName(): string
    {
        return 'posts';
    }

    protected function permissionAction(): string
    {
        return 'posts.bulk-delete';
    }
}
