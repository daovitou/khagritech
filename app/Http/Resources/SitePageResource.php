<?php

namespace App\Http\Resources;

use App\Models\SitePage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SitePage
 */
class SitePageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'row_no' => $this->row_no,
            'page_key' => $this->page_key,
            'is_system' => $this->is_system,
            'is_active' => $this->is_active,
            'extra_data' => $this->extra_data ?? [],
            'title' => $this->translated('title'),
            'slug' => $this->translated('slug'),
            'subtitle' => $this->translated('subtitle'),
            'content' => $this->translated('content'),
            'sections' => $this->translated('sections') ?? [],
            'meta_title' => $this->translated('meta_title'),
            'meta_description' => $this->translated('meta_description'),
            'translations' => $this->translationsMap([
                'title',
                'slug',
                'subtitle',
                'content',
                'sections',
                'meta_title',
                'meta_description',
            ]),
            'created_at' => $this->created_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
