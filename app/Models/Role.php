<?php

namespace App\Models;

use App\Models\Concerns\HasStandardLifecycle;
use App\Models\Concerns\UuidPivot;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property int $row_no
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property bool $is_system
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Role extends Model
{
    use HasStandardLifecycle;

    protected $fillable = [
        'row_no',
        'name',
        'slug',
        'description',
        'is_system',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'row_no' => 'integer',
            'is_system' => 'boolean',
        ];
    }

    /**
     * @return BelongsToMany<Permission, $this, UuidPivot>
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'permission_role')
            ->using(UuidPivot::class)
            ->withTimestamps();
    }

    /**
     * @return BelongsToMany<User, $this, UuidPivot>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'role_user')
            ->using(UuidPivot::class)
            ->withTimestamps();
    }
}
