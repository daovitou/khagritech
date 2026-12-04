<?php

namespace App\Http\Requests\Admin\Category;

use App\Http\Requests\Concerns\HasTranslationSlugRules;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCategoryRequest extends FormRequest
{
    use HasTranslationSlugRules;

    public function authorize(): bool
    {
        $user = $this->user();
        $action = $this->routeUuid() !== null ? 'categories.update' : 'categories.create';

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
            'code' => ['nullable', 'string', 'max:64', Rule::unique('categories', 'code')->ignore($id)],
            'icon' => ['nullable', 'string', 'max:64'],
            'image_id' => ['nullable', 'uuid', Rule::exists('media_assets', 'id')->whereNull('deleted_at')],
            'is_active' => ['required', 'boolean'],
            'translations' => ['required', 'array'],
            'translations.km' => ['required', 'array'],
            'translations.km.name' => ['required', 'string', 'max:255'],
            'translations.km.slug' => $this->localizedSlugRules('category_translations', 'category_id', 'km', $id),
            'translations.km.description' => ['nullable', 'string', 'max:5000'],
            'translations.km.meta_title' => ['nullable', 'string', 'max:255'],
            'translations.km.meta_description' => ['nullable', 'string', 'max:500'],
            'translations.en' => ['required', 'array'],
            'translations.en.name' => ['required', 'string', 'max:255'],
            'translations.en.slug' => $this->localizedSlugRules('category_translations', 'category_id', 'en', $id),
            'translations.en.description' => ['nullable', 'string', 'max:5000'],
            'translations.en.meta_title' => ['nullable', 'string', 'max:255'],
            'translations.en.meta_description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
