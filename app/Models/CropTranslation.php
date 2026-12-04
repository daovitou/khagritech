<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $crop_id
 * @property string $locale
 * @property string $name
 * @property string $slug
 * @property string|null $summary
 * @property string|null $growth_stages_guide
 * @property string|null $meta_title
 * @property string|null $meta_description
 */
class CropTranslation extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'crop_id',
        'locale',
        'name',
        'slug',
        'summary',
        'growth_stages_guide',
        'meta_title',
        'meta_description',
    ];

    /**
     * @return BelongsTo<Crop, $this>
     */
    public function crop(): BelongsTo
    {
        return $this->belongsTo(Crop::class);
    }
}
