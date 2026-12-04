<?php

namespace App\Models;

use App\Models\Concerns\HasStandardLifecycle;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialLink extends Model
{
    use HasStandardLifecycle;

    /**
     * @var list<string>
     */
    public const array PLATFORMS = [
        'facebook',
        'telegram',
        'youtube',
        'tiktok',
        'instagram',
        'linkedin',
        'x',
        'whatsapp',
        'messenger',
        'line',
        'wechat',
        'viber',
        'threads',
        'pinterest',
        'discord',
        'website',
    ];

    /**
     * @var list<string>
     */
    public const array ICONS = [
        'facebook',
        'telegram',
        'youtube',
        'tiktok',
        'instagram',
        'linkedin',
        'x',
        'whatsapp',
        'messenger',
        'line',
        'wechat',
        'viber',
        'threads',
        'pinterest',
        'discord',
        'globe',
        'share-2',
        'message-circle',
        'send',
        'play',
        'phone',
        'mail',
        'music-2',
        'map-pin',
        'shopping-bag',
        'headphones',
        'video',
        'store',
        'building-2',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'row_no',
        'platform',
        'icon',
        'icon_color',
        'custom_icon_id',
        'label',
        'label_km',
        'url',
        'handle',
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
     * @return BelongsTo<MediaAsset, $this>
     */
    public function customIcon(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'custom_icon_id');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
