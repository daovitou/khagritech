<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $site_page_id
 * @property string $locale
 * @property string $title
 * @property string $slug
 * @property string|null $subtitle
 * @property string|null $content
 * @property array<int, array<string, mixed>>|null $sections
 * @property string|null $meta_title
 * @property string|null $meta_description
 */
class SitePageTranslation extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'site_page_id',
        'locale',
        'title',
        'slug',
        'subtitle',
        'content',
        'sections',
        'meta_title',
        'meta_description',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sections' => 'array',
        ];
    }

    /**
     * @return BelongsTo<SitePage, $this>
     */
    public function sitePage(): BelongsTo
    {
        return $this->belongsTo(SitePage::class);
    }
}
