<?php

namespace App\Http\Requests\Admin\Product;

use App\Http\Requests\Concerns\HasTranslationSlugRules;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveProductRequest extends FormRequest
{
    use HasTranslationSlugRules;

    public function authorize(): bool
    {
        $user = $this->user();
        $action = $this->routeUuid() !== null ? 'products.update' : 'products.create';

        return $user instanceof User && $user->allowsAbilityAndPermission($action);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->routeUuid();

        return [
            'row_no' => ['required', 'integer', 'min:0', 'max:999999'],
            'category_id' => ['required', 'uuid', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'sku' => ['required', 'string', 'max:64', Rule::unique('products', 'sku')->ignore($id)],
            'npk_formula' => ['nullable', 'string', 'max:64'],
            'formulation_type' => ['required', 'string', Rule::in(['granular', 'water_soluble', 'liquid', 'organic_pellet', 'foliar'])],
            'crop_ids' => ['nullable', 'array'],
            'crop_ids.*' => ['required', 'uuid', Rule::exists('crops', 'id')->whereNull('deleted_at')],
            'packaging_variants' => ['nullable', 'array'],
            'packaging_variants.*.size' => ['required', 'string', 'max:64'],
            'packaging_variants.*.unit' => ['required', 'string', 'max:32'],
            'packaging_variants.*.sku_suffix' => ['nullable', 'string', 'max:32'],
            'packaging_variants.*.price_note' => ['nullable', 'string', 'max:120'],
            'nutrients' => ['nullable', 'array'],
            'nutrients.*.symbol' => ['required', 'string', 'max:24'],
            'nutrients.*.name_en' => ['required', 'string', 'max:120'],
            'nutrients.*.name_km' => ['required', 'string', 'max:120'],
            'nutrients.*.percentage' => ['required', 'string', 'max:32'],
            'application_schedules' => ['nullable', 'array'],
            'application_schedules.*.stage_en' => ['required', 'string', 'max:160'],
            'application_schedules.*.stage_km' => ['required', 'string', 'max:160'],
            'application_schedules.*.dosage' => ['required', 'string', 'max:120'],
            'application_schedules.*.method_en' => ['required', 'string', 'max:255'],
            'application_schedules.*.method_km' => ['required', 'string', 'max:255'],
            'primary_image_id' => ['nullable', 'uuid', Rule::exists('media_assets', 'id')->whereNull('deleted_at')],
            'thumbnail' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'gallery_image_ids' => ['nullable', 'array'],
            'gallery_image_ids.*' => ['required', 'uuid', Rule::exists('media_assets', 'id')->whereNull('deleted_at')],
            'brochure_media_id' => ['nullable', 'uuid', Rule::exists('media_assets', 'id')->whereNull('deleted_at')],
            'is_featured' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'translations' => ['required', 'array'],
            'translations.km' => ['required', 'array'],
            'translations.km.name' => ['required', 'string', 'max:255'],
            'translations.km.slug' => $this->localizedSlugRules('product_translations', 'product_id', 'km', $id),
            'translations.km.short_description' => ['nullable', 'string', 'max:1000'],
            'translations.km.description' => ['nullable', 'string', 'max:15000'],
            'translations.km.usage_instructions' => ['nullable', 'string', 'max:10000'],
            'translations.km.safety_precautions' => ['nullable', 'string', 'max:5000'],
            'translations.km.meta_title' => ['nullable', 'string', 'max:255'],
            'translations.km.meta_description' => ['nullable', 'string', 'max:500'],
            'translations.en' => ['required', 'array'],
            'translations.en.name' => ['required', 'string', 'max:255'],
            'translations.en.slug' => $this->localizedSlugRules('product_translations', 'product_id', 'en', $id),
            'translations.en.short_description' => ['nullable', 'string', 'max:1000'],
            'translations.en.description' => ['nullable', 'string', 'max:15000'],
            'translations.en.usage_instructions' => ['nullable', 'string', 'max:10000'],
            'translations.en.safety_precautions' => ['nullable', 'string', 'max:5000'],
            'translations.en.meta_title' => ['nullable', 'string', 'max:255'],
            'translations.en.meta_description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
