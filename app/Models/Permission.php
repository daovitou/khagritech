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
 * @property string $module
 * @property string $action
 * @property string $name
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Permission extends Model
{
    use HasStandardLifecycle;

    /**
     * Standard 8 lifecycle actions enforced across modules.
     *
     * @var list<string>
     */
    public const array ACTIONS = [
        'view',
        'create',
        'update',
        'delete',
        'restore',
        'destroy',
        'bulk-delete',
        'bulk-destroy',
    ];

    /**
     * All RBAC-managed modules.
     *
     * @var list<string>
     */
    public const array MODULES = [
        'products',
        'categories',
        'crops',
        'posts',
        'case_studies',
        'dealers',
        'inquiries',
        'media',
        'pages',
        'slides',
        'sponsors',
        'social_links',
        'settings',
        'users',
        'roles',
        'activity_logs',
    ];

    protected $fillable = [
        'row_no',
        'module',
        'action',
        'name',
        'description',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'row_no' => 'integer',
        ];
    }

    /**
     * @return BelongsToMany<Role, $this, UuidPivot>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'permission_role')
            ->using(UuidPivot::class)
            ->withTimestamps();
    }
}
