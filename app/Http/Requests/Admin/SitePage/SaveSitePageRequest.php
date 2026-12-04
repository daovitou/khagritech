<?php

namespace App\Http\Requests\Admin\SitePage;

use App\Http\Requests\Concerns\HasTranslationSlugRules;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSitePageRequest extends FormRequest
{
    use HasTranslationSlugRules;

    public function authorize(): bool
    {
        $user = $this->user();
        $action = $this->routeUuid() !== null ? 'pages.update' : 'pages.create';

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
            'page_key' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('site_pages', 'page_key')->ignore($id),
            ],
            'is_active' => ['required', 'boolean'],
            'extra_data' => ['nullable', 'array'],
            'translations' => ['required', 'array'],
            'translations.km' => ['required', 'array'],
            'translations.km.title' => ['required', 'string', 'max:255'],
            'translations.km.slug' => $this->localizedSlugRules('site_page_translations', 'site_page_id', 'km', $id),
            'translations.km.subtitle' => ['nullable', 'string', 'max:500'],
            'translations.km.content' => ['nullable', 'string', 'max:30000'],
            'translations.km.sections' => ['nullable', 'array'],
            'translations.km.sections.*.title' => ['required', 'string', 'max:255'],
            'translations.km.sections.*.body' => ['required', 'string', 'max:10000'],
            'translations.km.meta_title' => ['nullable', 'string', 'max:255'],
            'translations.km.meta_description' => ['nullable', 'string', 'max:500'],
            'translations.en' => ['required', 'array'],
            'translations.en.title' => ['required', 'string', 'max:255'],
            'translations.en.slug' => $this->localizedSlugRules('site_page_translations', 'site_page_id', 'en', $id),
            'translations.en.subtitle' => ['nullable', 'string', 'max:500'],
            'translations.en.content' => ['nullable', 'string', 'max:30000'],
            'translations.en.sections' => ['nullable', 'array'],
            'translations.en.sections.*.title' => ['required', 'string', 'max:255'],
            'translations.en.sections.*.body' => ['required', 'string', 'max:10000'],
            'translations.en.meta_title' => ['nullable', 'string', 'max:255'],
            'translations.en.meta_description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
