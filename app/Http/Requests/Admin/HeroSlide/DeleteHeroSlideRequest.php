<?php

namespace App\Http\Requests\Admin\HeroSlide;

use App\Http\Requests\Concerns\BaseDeleteRequest;
use App\Models\HeroSlide;

class DeleteHeroSlideRequest extends BaseDeleteRequest
{
    protected function modelClass(): string
    {
        return HeroSlide::class;
    }

    protected function permissionAction(): string
    {
        return 'slides.delete';
    }
}
