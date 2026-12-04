<?php

namespace App\Models;

use App\Models\Concerns\HasStandardLifecycle;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property int $row_no
 * @property string|null $crop_id
 * @property string|null $product_id
 * @property string|null $featured_image_id
 * @property string $province
 * @property string|null $yield_increase_percent
 * @property Carbon|null $trial_date
 * @property bool $is_featured
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class CaseStudy extends Model
{
    use HasStandardLifecycle;
    use HasTranslations;

    protected $fillable = [
        'row_no',
        'crop_id',
        'product_id',
        'featured_image_id',
        'province',
        'yield_increase_percent',
        'trial_date',
        'is_featured',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'row_no' => 'integer',
            'yield_increase_percent' => 'decimal:2',
            'trial_date' => 'date',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<CaseStudyTranslation, $this>
     */
    public function translations(): HasMany
    {
        return $this->hasMany(CaseStudyTranslation::class);
    }

    /**
     * @return BelongsTo<Crop, $this>
     */
    public function crop(): BelongsTo
    {
        return $this->belongsTo(Crop::class);
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<MediaAsset, $this>
     */
    public function featuredImage(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'featured_image_id');
    }

    /**
     * @param  Builder<CaseStudy>  $query
     * @return Builder<CaseStudy>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
