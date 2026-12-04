<?php

namespace App\Http\Requests\Admin\Post;

use App\Http\Requests\Concerns\BaseRestoreRequest;
use App\Models\Post;

class RestorePostRequest extends BaseRestoreRequest
{
    protected function modelClass(): string
    {
        return Post::class;
    }

    protected function permissionAction(): string
    {
        return 'posts.restore';
    }
}
