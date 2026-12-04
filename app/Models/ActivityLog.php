<?php

namespace App\Models;

use App\Models\Concerns\HasStandardLifecycle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property int $row_no
 * @property string|null $user_id
 * @property string $action
 * @property string $subject_type
 * @property string|null $subject_id
 * @property string $channel
 * @property string|null $ip_address
 * @property array<string, mixed>|null $metadata
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class ActivityLog extends Model
{
    use HasStandardLifecycle;

    protected $fillable = [
        'row_no',
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'channel',
        'ip_address',
        'metadata',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'row_no' => 'integer',
            'metadata' => 'array',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
