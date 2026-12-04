<?php

namespace App\Http\Requests\Admin\CaseStudy;

use App\Http\Requests\Concerns\HasTranslationSlugRules;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCaseStudyRequest extends FormRequest
{
    use HasTranslationSlugRules;

    public function authorize(): bool
    {
        $user = $this->user();
        $action = $this->routeUuid() !== null ? 'case_studies.update' : 'case_studies.create';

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
            'crop_id' => ['nullable', 'uuid', Rule::exists('crops', 'id')->whereNull('deleted_at')],
            'product_id' => ['nullable', 'uuid', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'featured_image_id' => ['nullable', 'uuid', Rule::exists('media_assets', 'id')->whereNull('deleted_at')],
            'province' => ['required', 'string', 'max:120'],
            'yield_increase_percent' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'trial_date' => ['nullable', 'date'],
            'is_featured' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
            'translations' => ['required', 'array'],
            'translations.km' => ['required', 'array'],
            'translations.km.title' => ['required', 'string', 'max:255'],
            'translations.km.slug' => $this->localizedSlugRules('case_study_translations', 'case_study_id', 'km', $id),
            'translations.km.farmer_or_farm_name' => ['nullable', 'string', 'max:255'],
            'translations.km.summary' => ['nullable', 'string', 'max:2000'],
            'translations.km.challenge' => ['nullable', 'string', 'max:10000'],
            'translations.km.solution' => ['nullable', 'string', 'max:10000'],
            'translations.km.results' => ['nullable', 'string', 'max:10000'],
            'translations.km.meta_title' => ['nullable', 'string', 'max:255'],
            'translations.km.meta_description' => ['nullable', 'string', 'max:500'],
            'translations.en' => ['required', 'array'],
            'translations.en.title' => ['required', 'string', 'max:255'],
            'translations.en.slug' => $this->localizedSlugRules('case_study_translations', 'case_study_id', 'en', $id),
            'translations.en.farmer_or_farm_name' => ['nullable', 'string', 'max:255'],
            'translations.en.summary' => ['nullable', 'string', 'max:2000'],
            'translations.en.challenge' => ['nullable', 'string', 'max:10000'],
            'translations.en.solution' => ['nullable', 'string', 'max:10000'],
            'translations.en.results' => ['nullable', 'string', 'max:10000'],
            'translations.en.meta_title' => ['nullable', 'string', 'max:255'],
            'translations.en.meta_description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
