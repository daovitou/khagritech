<?php

namespace App\Models;

use App\Models\Concerns\HasStandardLifecycle;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property int $row_no
 * @property string $page_key
 * @property bool $is_system
 * @property bool $is_active
 * @property array<string, mixed>|null $extra_data
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class SitePage extends Model
{
    use HasStandardLifecycle;
    use HasTranslations;

    protected $fillable = [
        'row_no',
        'page_key',
        'is_system',
        'is_active',
        'extra_data',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'row_no' => 'integer',
            'is_system' => 'boolean',
            'is_active' => 'boolean',
            'extra_data' => 'array',
        ];
    }

    /**
     * @return HasMany<SitePageTranslation, $this>
     */
    public function translations(): HasMany
    {
        return $this->hasMany(SitePageTranslation::class);
    }

    /**
     * @param  Builder<SitePage>  $query
     * @return Builder<SitePage>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
