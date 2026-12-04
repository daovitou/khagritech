<?php

namespace App\Http\Requests\Admin\Post;

use App\Http\Requests\Concerns\BaseReorderRequest;

class ReorderPostRequest extends BaseReorderRequest
{
    protected function tableName(): string
    {
        return 'posts';
    }

    protected function permissionAction(): string
    {
        return 'posts.update';
    }
}
