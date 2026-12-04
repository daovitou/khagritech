<?php

namespace App\Http\Resources;

use App\Models\Dealer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Dealer
 */
class DealerResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'row_no' => $this->row_no,
            'province' => $this->province,
            'district' => $this->district,
            'phone' => $this->phone,
            'telegram' => $this->telegram,
            'email' => $this->email,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'map_url' => $this->map_url,
            'is_featured' => $this->is_featured,
            'is_active' => $this->is_active,
            'name' => $this->translated('name'),
            'slug' => $this->translated('slug'),
            'address' => $this->translated('address'),
            'working_hours' => $this->translated('working_hours'),
            'notes' => $this->translated('notes'),
            'translations' => $this->translationsMap(['name', 'slug', 'address', 'working_hours', 'notes', 'meta_title', 'meta_description']),
            'created_at' => $this->created_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
