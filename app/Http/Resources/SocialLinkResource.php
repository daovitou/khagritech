<?php

namespace App\Http\Resources;

use App\Models\SocialLink;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SocialLink
 */
class SocialLinkResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'row_no' => $this->row_no,
            'platform' => $this->platform,
            'icon' => $this->icon ?? $this->platform,
            'icon_color' => $this->icon_color,
            'custom_icon_id' => $this->custom_icon_id,
            'custom_icon' => $this->whenLoaded('customIcon', fn (): ?array => $this->customIcon ? (new MediaAssetResource($this->customIcon))->resolve() : null),
            'label' => $this->label,
            'label_km' => $this->label_km,
            'url' => $this->url,
            'handle' => $this->handle,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
