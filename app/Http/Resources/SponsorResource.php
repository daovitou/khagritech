<?php

namespace App\Http\Resources;

use App\Models\Sponsor;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Sponsor
 */
class SponsorResource extends JsonResource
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
            'name_km' => $this->name_km,
            'logo_id' => $this->logo_id,
            'website_url' => $this->website_url,
            'is_active' => $this->is_active,
            'logo' => $this->whenLoaded('logo', fn (): ?array => $this->logo ? (new MediaAssetResource($this->logo))->resolve() : null),
            'created_at' => $this->created_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
