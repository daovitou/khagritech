<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Base pivot model supporting UUID primary keys.
 */
class UuidPivot extends Pivot
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';
}
