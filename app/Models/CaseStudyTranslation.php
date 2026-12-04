<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $case_study_id
 * @property string $locale
 * @property string $title
 * @property string $slug
 * @property string|null $farmer_or_farm_name
 * @property string|null $summary
 * @property string|null $challenge
 * @property string|null $solution
 * @property string|null $results
 * @property string|null $meta_title
 * @property string|null $meta_description
 */
class CaseStudyTranslation extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'case_study_id',
        'locale',
        'title',
        'slug',
        'farmer_or_farm_name',
        'summary',
        'challenge',
        'solution',
        'results',
        'meta_title',
        'meta_description',
    ];

    /**
     * @return BelongsTo<CaseStudy, $this>
     */
    public function caseStudy(): BelongsTo
    {
        return $this->belongsTo(CaseStudy::class);
    }
}
