<?php

namespace App\Http\Requests\Admin\Post;

use App\Http\Requests\Concerns\BaseDeleteRequest;
use App\Models\Post;

class DeletePostRequest extends BaseDeleteRequest
{
    protected function modelClass(): string
    {
        return Post::class;
    }

    protected function permissionAction(): string
    {
        return 'posts.delete';
    }
}
