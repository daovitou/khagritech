<?php

namespace App\Http\Resources;

use App\Models\CaseStudy;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin CaseStudy
 */
class CaseStudyResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'row_no' => $this->row_no,
            'crop_id' => $this->crop_id,
            'product_id' => $this->product_id,
            'province' => $this->province,
            'yield_increase_percent' => $this->yield_increase_percent,
            'trial_date' => $this->trial_date?->toDateString(),
            'is_featured' => $this->is_featured,
            'is_active' => $this->is_active,
            'title' => $this->translated('title'),
            'slug' => $this->translated('slug'),
            'farmer_or_farm_name' => $this->translated('farmer_or_farm_name'),
            'summary' => $this->translated('summary'),
            'challenge' => $this->translated('challenge'),
            'solution' => $this->translated('solution'),
            'results' => $this->translated('results'),
            'meta_title' => $this->translated('meta_title'),
            'meta_description' => $this->translated('meta_description'),
            'crop' => $this->whenLoaded('crop', fn (): ?array => $this->crop ? (new CropResource($this->crop))->resolve() : null),
            'product' => $this->whenLoaded('product', fn (): ?array => $this->product ? (new ProductResource($this->product))->resolve() : null),
            'featured_image' => $this->whenLoaded('featuredImage', fn (): ?array => $this->featuredImage ? (new MediaAssetResource($this->featuredImage))->resolve() : null),
            'translations' => $this->translationsMap(['title', 'slug', 'farmer_or_farm_name', 'summary', 'challenge', 'solution', 'results', 'meta_title', 'meta_description']),
            'created_at' => $this->created_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
