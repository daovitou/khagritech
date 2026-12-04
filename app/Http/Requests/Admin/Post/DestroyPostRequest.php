<?php

namespace App\Http\Requests\Admin\Post;

use App\Http\Requests\Concerns\BaseDestroyRequest;
use App\Models\Post;

class DestroyPostRequest extends BaseDestroyRequest
{
    protected function modelClass(): string
    {
        return Post::class;
    }

    protected function permissionAction(): string
    {
        return 'posts.destroy';
    }
}
