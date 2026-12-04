<?php

namespace App\Http\Resources;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Category
 */
class CategoryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'row_no' => $this->row_no,
            'code' => $this->code,
            'icon' => $this->icon,
            'is_active' => $this->is_active,
            'name' => $this->translated('name'),
            'slug' => $this->translated('slug'),
            'description' => $this->translated('description'),
            'meta_title' => $this->translated('meta_title'),
            'meta_description' => $this->translated('meta_description'),
            'image' => $this->whenLoaded('image', fn (): ?array => $this->image ? (new MediaAssetResource($this->image))->resolve() : null),
            'translations' => $this->translationsMap(['name', 'slug', 'description', 'meta_title', 'meta_description']),
            'created_at' => $this->created_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
