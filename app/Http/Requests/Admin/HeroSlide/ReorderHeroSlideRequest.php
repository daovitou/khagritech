<?php

namespace App\Http\Requests\Admin\HeroSlide;

use App\Http\Requests\Concerns\BaseReorderRequest;

class ReorderHeroSlideRequest extends BaseReorderRequest
{
    protected function tableName(): string
    {
        return 'hero_slides';
    }

    protected function permissionAction(): string
    {
        return 'slides.update';
    }
}
