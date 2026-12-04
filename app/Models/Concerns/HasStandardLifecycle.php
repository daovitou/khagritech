<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Shared UUID primary key, SoftDeletes, and row_no ordering behavior.
 */
trait HasStandardLifecycle
{
    use HasUuids;
    use SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Order query results by row_no ascending, then secondary sort.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  'asc'|'desc'  $secondaryDirection
     * @return Builder<TModel>
     */
    public function scopeOrdered(Builder $query, string $secondaryColumn = 'created_at', string $secondaryDirection = 'desc'): Builder
    {
        return $query
            ->orderBy($this->getTable().'.row_no', 'asc')
            ->orderBy($this->getTable().'.'.$secondaryColumn, $secondaryDirection);
    }
}
