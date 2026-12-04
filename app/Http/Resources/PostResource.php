<?php

namespace App\Http\Resources;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Post
 */
class PostResource extends JsonResource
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
            'author_id' => $this->author_id,
            'post_type' => $this->post_type,
            'status' => $this->status,
            'is_featured' => $this->is_featured,
            'published_at' => $this->published_at?->toISOString(),
            'title' => $this->translated('title'),
            'slug' => $this->translated('slug'),
            'excerpt' => $this->translated('excerpt'),
            'content' => $this->translated('content'),
            'meta_title' => $this->translated('meta_title'),
            'meta_description' => $this->translated('meta_description'),
            'category' => $this->whenLoaded('category', fn (): ?array => $this->category ? (new CategoryResource($this->category))->resolve() : null),
            'author' => $this->whenLoaded('author', fn (): ?array => $this->author ? ['id' => $this->author->id, 'name' => $this->author->name] : null),
            'featured_image' => $this->whenLoaded('featuredImage', fn (): ?array => $this->featuredImage ? (new MediaAssetResource($this->featuredImage))->resolve() : null),
            'translations' => $this->translationsMap(['title', 'slug', 'excerpt', 'content', 'meta_title', 'meta_description']),
            'created_at' => $this->created_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
