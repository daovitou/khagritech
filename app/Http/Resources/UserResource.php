<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class UserResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'row_no' => $this->row_no,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'avatar_id' => $this->avatar_id,
            'avatar_url' => $this->avatar?->url,
            'is_active' => $this->is_active,
            'two_factor_enabled' => $this->hasTwoFactorEnabled(),
            'two_factor_confirmed_at' => $this->two_factor_confirmed_at?->toISOString(),
            'roles' => $this->whenLoaded('roles', fn (): array => $this->roles->map(fn ($r): array => [
                'id' => $r->id,
                'name' => $r->name,
                'slug' => $r->slug,
            ])->values()->all()),
            'permissions' => $this->allPermissions(),
            'created_at' => $this->created_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
