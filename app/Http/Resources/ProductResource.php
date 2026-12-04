<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Product
 */
class ProductResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'row_no' => $this->row_no,
            'category_id' => $this->category_id,
            'sku' => $this->sku,
            'npk_formula' => $this->npk_formula,
            'formulation_type' => $this->formulation_type,
            'packaging_variants' => $this->packaging_variants ?? [],
            'nutrients' => $this->nutrients ?? [],
            'application_schedules' => $this->application_schedules ?? [],
            'gallery_image_ids' => $this->gallery_image_ids ?? [],
            'is_featured' => $this->is_featured,
            'is_active' => $this->is_active,
            'published_at' => $this->published_at?->toISOString(),
            'name' => $this->translated('name'),
            'slug' => $this->translated('slug'),
            'short_description' => $this->translated('short_description'),
            'description' => $this->translated('description'),
            'usage_instructions' => $this->translated('usage_instructions'),
            'safety_precautions' => $this->translated('safety_precautions'),
            'meta_title' => $this->translated('meta_title'),
            'meta_description' => $this->translated('meta_description'),
            'category' => $this->whenLoaded('category', fn (): ?array => $this->category ? (new CategoryResource($this->category))->resolve() : null),
            'crops' => $this->whenLoaded('crops', fn (): array => CropResource::collection($this->crops)->resolve()),
            'primary_image' => $this->whenLoaded('primaryImage', fn (): ?array => $this->primaryImage ? (new MediaAssetResource($this->primaryImage))->resolve() : null),
            'brochure_media' => $this->whenLoaded('brochureMedia', fn (): ?array => $this->brochureMedia ? (new MediaAssetResource($this->brochureMedia))->resolve() : null),
            'translations' => $this->translationsMap([
                'name',
                'slug',
                'short_description',
                'description',
                'usage_instructions',
                'safety_precautions',
                'meta_title',
                'meta_description',
            ]),
            'created_at' => $this->created_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
