<?php

namespace App\Http\Resources;

use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Inquiry
 */
class InquiryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'row_no' => $this->row_no,
            'product_id' => $this->product_id,
            'inquiry_type' => $this->inquiry_type,
            'full_name' => $this->full_name,
            'phone' => $this->phone,
            'email' => $this->email,
            'company_or_farm' => $this->company_or_farm,
            'province' => $this->province,
            'subject' => $this->subject,
            'message' => $this->message,
            'status' => $this->status,
            'admin_notes' => $this->admin_notes,
            'locale' => $this->locale,
            'product' => $this->whenLoaded('product', fn (): ?array => $this->product ? (new ProductResource($this->product))->resolve() : null),
            'created_at' => $this->created_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
