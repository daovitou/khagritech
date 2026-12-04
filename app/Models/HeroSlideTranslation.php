<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HeroSlideTranslation extends Model
{
    use HasUuids;

    protected $keyType = 'string';

    public $incrementing = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'hero_slide_id',
        'locale',
        'badge',
        'title',
        'subtitle',
        'cta_label',
        'secondary_cta_label',
    ];

    /**
     * @return BelongsTo<HeroSlide, $this>
     */
    public function heroSlide(): BelongsTo
    {
        return $this->belongsTo(HeroSlide::class, 'hero_slide_id');
    }
}
