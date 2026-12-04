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
 * @property string $category_id
 * @property string $sku
 * @property string|null $npk_formula
 * @property string $formulation_type
 * @property array<int, array<string, mixed>>|null $packaging_variants
 * @property array<int, array<string, mixed>>|null $nutrients
 * @property array<int, array<string, mixed>>|null $application_schedules
 * @property string|null $primary_image_id
 * @property array<int, string>|null $gallery_image_ids
 * @property string|null $brochure_media_id
 * @property bool $is_featured
 * @property bool $is_active
 * @property Carbon|null $published_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Product extends Model
{
    use HasStandardLifecycle;
    use HasTranslations;

    protected $fillable = [
        'row_no',
        'category_id',
        'sku',
        'npk_formula',
        'formulation_type',
        'packaging_variants',
        'nutrients',
        'application_schedules',
        'primary_image_id',
        'gallery_image_ids',
        'brochure_media_id',
        'is_featured',
        'is_active',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'row_no' => 'integer',
            'packaging_variants' => 'array',
            'nutrients' => 'array',
            'application_schedules' => 'array',
            'gallery_image_ids' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return HasMany<ProductTranslation, $this>
     */
    public function translations(): HasMany
    {
        return $this->hasMany(ProductTranslation::class);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsToMany<Crop, $this, UuidPivot>
     */
    public function crops(): BelongsToMany
    {
        return $this->belongsToMany(Crop::class, 'crop_product')
            ->using(UuidPivot::class)
            ->withTimestamps();
    }

    /**
     * @return BelongsTo<MediaAsset, $this>
     */
    public function primaryImage(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'primary_image_id');
    }

    /**
     * @return BelongsTo<MediaAsset, $this>
     */
    public function brochureMedia(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'brochure_media_id');
    }

    /**
     * @return HasMany<CaseStudy, $this>
     */
    public function caseStudies(): HasMany
    {
        return $this->hasMany(CaseStudy::class);
    }

    /**
     * @return HasMany<Inquiry, $this>
     */
    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    /**
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
