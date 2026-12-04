<?php

namespace App\Http\Requests\Admin\Inquiry;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User && $user->allowsAbilityAndPermission('inquiries.update');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'row_no' => ['required', 'integer', 'min:0', 'max:999999'],
            'status' => ['required', 'string', Rule::in(['new', 'in_progress', 'resolved', 'closed'])],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
            'inquiry_type' => ['sometimes', 'string', Rule::in(['general', 'quotation', 'agronomy', 'dealership'])],
        ];
    }
}
