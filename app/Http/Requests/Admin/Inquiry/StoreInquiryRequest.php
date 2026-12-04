<?php

namespace App\Http\Requests\Admin\Inquiry;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User && $user->allowsAbilityAndPermission('inquiries.create');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'row_no' => ['required', 'integer', 'min:0', 'max:999999'],
            'product_id' => ['nullable', 'uuid', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'inquiry_type' => ['required', 'string', Rule::in(['general', 'quotation', 'agronomy', 'dealership'])],
            'full_name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[0-9+\-\s()]{7,40}$/'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'company_or_farm' => ['nullable', 'string', 'max:200'],
            'province' => ['nullable', 'string', 'max:120'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:5', 'max:5000'],
            'status' => ['required', 'string', Rule::in(['new', 'in_progress', 'resolved', 'closed'])],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
            'locale' => ['required', 'string', Rule::in(['km', 'en'])],
        ];
    }
}
