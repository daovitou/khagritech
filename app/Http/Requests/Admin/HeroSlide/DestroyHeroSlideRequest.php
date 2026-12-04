<?php

namespace App\Http\Requests\Admin\HeroSlide;

use App\Http\Requests\Concerns\BaseDestroyRequest;
use App\Models\HeroSlide;

class DestroyHeroSlideRequest extends BaseDestroyRequest
{
    protected function modelClass(): string
    {
        return HeroSlide::class;
    }

    protected function permissionAction(): string
    {
        return 'slides.destroy';
    }
}
