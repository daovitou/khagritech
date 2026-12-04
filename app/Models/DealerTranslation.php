<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $dealer_id
 * @property string $locale
 * @property string $name
 * @property string $slug
 * @property string $address
 * @property string|null $working_hours
 * @property string|null $notes
 * @property string|null $meta_title
 * @property string|null $meta_description
 */
class DealerTranslation extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'dealer_id',
        'locale',
        'name',
        'slug',
        'address',
        'working_hours',
        'notes',
        'meta_title',
        'meta_description',
    ];

    /**
     * @return BelongsTo<Dealer, $this>
     */
    public function dealer(): BelongsTo
    {
        return $this->belongsTo(Dealer::class);
    }
}
