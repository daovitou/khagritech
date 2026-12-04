<?php

namespace App\Http\Requests\Admin\HeroSlide;

use App\Http\Requests\Concerns\BaseRestoreRequest;
use App\Models\HeroSlide;

class RestoreHeroSlideRequest extends BaseRestoreRequest
{
    protected function modelClass(): string
    {
        return HeroSlide::class;
    }

    protected function permissionAction(): string
    {
        return 'slides.restore';
    }
}
