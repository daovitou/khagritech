<?php

namespace App\Http\Requests\PublicSite;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePublicInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'product_id' => ['nullable', 'uuid', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'inquiry_type' => ['required', 'string', Rule::in(['general', 'quotation', 'agronomy', 'dealership'])],
            'full_name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[0-9+\-\s()]{7,40}$/'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'company_or_farm' => ['nullable', 'string', 'max:200'],
            'province' => ['nullable', 'string', 'max:120'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:5', 'max:5000'],
            'locale' => ['nullable', 'string', Rule::in(['km', 'en'])],
        ];
    }
}
