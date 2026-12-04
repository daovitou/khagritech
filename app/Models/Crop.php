<?php

namespace App\Models;

use App\Models\Concerns\HasStandardLifecycle;
use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\UuidPivot;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property int $row_no
 * @property string|null $season_type
 * @property string|null $image_id
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Crop extends Model
{
    use HasStandardLifecycle;
    use HasTranslations;

    protected $fillable = [
        'row_no',
        'season_type',
        'image_id',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'row_no' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<CropTranslation, $this>
     */
    public function translations(): HasMany
    {
        return $this->hasMany(CropTranslation::class);
    }

    /**
     * @return BelongsTo<MediaAsset, $this>
     */
    public function image(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'image_id');
    }

    /**
     * @return BelongsToMany<Product, $this, UuidPivot>
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'crop_product')
            ->using(UuidPivot::class)
            ->withTimestamps();
    }

    /**
     * @return HasMany<CaseStudy, $this>
     */
    public function caseStudies(): HasMany
    {
        return $this->hasMany(CaseStudy::class);
    }

    /**
     * @param  Builder<Crop>  $query
     * @return Builder<Crop>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
