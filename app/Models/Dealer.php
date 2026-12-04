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
 * @property string $province
 * @property string|null $district
 * @property string $phone
 * @property string|null $telegram
 * @property string|null $email
 * @property string|null $latitude
 * @property string|null $longitude
 * @property string|null $map_url
 * @property bool $is_featured
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Dealer extends Model
{
    use HasStandardLifecycle;
    use HasTranslations;

    protected $fillable = [
        'row_no',
        'province',
        'district',
        'phone',
        'telegram',
        'email',
        'latitude',
        'longitude',
        'map_url',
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
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<DealerTranslation, $this>
     */
    public function translations(): HasMany
    {
        return $this->hasMany(DealerTranslation::class);
    }

    /**
     * @param  Builder<Dealer>  $query
     * @return Builder<Dealer>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
