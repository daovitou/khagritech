<?php

namespace App\Http\Requests\Admin\HeroSlide;

use App\Http\Requests\Concerns\BaseBulkDeleteRequest;

class BulkDeleteHeroSlideRequest extends BaseBulkDeleteRequest
{
    protected function tableName(): string
    {
        return 'hero_slides';
    }

    protected function permissionAction(): string
    {
        return 'slides.bulk-delete';
    }
}
