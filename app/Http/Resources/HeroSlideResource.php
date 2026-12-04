<?php

namespace App\Http\Resources;

use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin HeroSlide
 */
class HeroSlideResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'row_no' => $this->row_no,
            'slide_type' => $this->slide_type,
            'image_id' => $this->image_id,
            'product_id' => $this->product_id,
            'cta_url' => $this->cta_url,
            'is_active' => $this->is_active,
            'badge' => $this->translated('badge'),
            'title' => $this->translated('title'),
            'subtitle' => $this->translated('subtitle'),
            'cta_label' => $this->translated('cta_label'),
            'secondary_cta_label' => $this->translated('secondary_cta_label'),
            'image' => $this->whenLoaded('image', fn (): ?array => $this->image ? (new MediaAssetResource($this->image))->resolve() : null),
            'product' => $this->whenLoaded('product', fn (): ?array => $this->product ? (new ProductResource($this->product))->resolve() : null),
            'translations' => $this->translationsMap([
                'badge',
                'title',
                'subtitle',
                'cta_label',
                'secondary_cta_label',
            ]),
            'created_at' => $this->created_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
