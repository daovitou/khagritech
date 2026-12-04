<?php

namespace App\Http\Requests\Admin\HeroSlide;

use App\Http\Requests\Concerns\BaseBulkDestroyRequest;

class BulkDestroyHeroSlideRequest extends BaseBulkDestroyRequest
{
    protected function tableName(): string
    {
        return 'hero_slides';
    }

    protected function permissionAction(): string
    {
        return 'slides.bulk-destroy';
    }
}
