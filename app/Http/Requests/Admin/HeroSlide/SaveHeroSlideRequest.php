<?php

namespace App\Http\Requests\Admin\HeroSlide;

use App\Http\Requests\Concerns\HasTranslationSlugRules;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveHeroSlideRequest extends FormRequest
{
    use HasTranslationSlugRules;

    public function authorize(): bool
    {
        $user = $this->user();
        $action = $this->routeUuid() !== null ? 'slides.update' : 'slides.create';

        return $user instanceof User && $user->allowsAbilityAndPermission($action);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'row_no' => ['required', 'integer', 'min:0', 'max:999999'],
            'slide_type' => ['required', 'string', Rule::in(['hero', 'product', 'custom'])],
            'image_id' => ['nullable', 'uuid', Rule::exists('media_assets', 'id')->whereNull('deleted_at')],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'product_id' => ['nullable', 'uuid', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'translations' => ['required', 'array'],
            'translations.km' => ['required', 'array'],
            'translations.km.badge' => ['nullable', 'string', 'max:160'],
            'translations.km.title' => ['required', 'string', 'max:255'],
            'translations.km.subtitle' => ['nullable', 'string', 'max:1000'],
            'translations.km.cta_label' => ['nullable', 'string', 'max:120'],
            'translations.km.secondary_cta_label' => ['nullable', 'string', 'max:120'],
            'translations.en' => ['required', 'array'],
            'translations.en.badge' => ['nullable', 'string', 'max:160'],
            'translations.en.title' => ['required', 'string', 'max:255'],
            'translations.en.subtitle' => ['nullable', 'string', 'max:1000'],
            'translations.en.cta_label' => ['nullable', 'string', 'max:120'],
            'translations.en.secondary_cta_label' => ['nullable', 'string', 'max:120'],
        ];
    }
}
