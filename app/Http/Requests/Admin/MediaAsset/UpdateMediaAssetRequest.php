<?php

namespace App\Http\Requests\Admin\MediaAsset;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMediaAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User && $user->allowsAbilityAndPermission('media.update');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'row_no' => ['required', 'integer', 'min:0', 'max:999999'],
            'collection' => ['required', 'string', Rule::in(['general', 'products', 'categories', 'crops', 'posts', 'case_studies', 'brochures'])],
            'alt_km' => ['nullable', 'string', 'max:255'],
            'alt_en' => ['nullable', 'string', 'max:255'],
        ];
    }
}
