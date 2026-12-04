<?php

namespace App\Http\Requests\Admin\Post;

use App\Http\Requests\Concerns\BaseBulkDestroyRequest;

class BulkDestroyPostRequest extends BaseBulkDestroyRequest
{
    protected function tableName(): string
    {
        return 'posts';
    }

    protected function permissionAction(): string
    {
        return 'posts.bulk-destroy';
    }
}
