<?php

namespace App\Http\Requests\Admin\Dealer;

use App\Http\Requests\Concerns\HasTranslationSlugRules;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class SaveDealerRequest extends FormRequest
{
    use HasTranslationSlugRules;

    public function authorize(): bool
    {
        $user = $this->user();
        $action = $this->routeUuid() !== null ? 'dealers.update' : 'dealers.create';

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
            'province' => ['required', 'string', 'max:120'],
            'district' => ['nullable', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:50', 'regex:/^[0-9+\-\s()]{7,50}$/'],
            'telegram' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'map_url' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
            'translations' => ['required', 'array'],
            'translations.km' => ['required', 'array'],
            'translations.km.name' => ['required', 'string', 'max:255'],
            'translations.km.slug' => $this->localizedSlugRules('dealer_translations', 'dealer_id', 'km', $id),
            'translations.km.address' => ['required', 'string', 'max:1000'],
            'translations.km.working_hours' => ['nullable', 'string', 'max:255'],
            'translations.km.notes' => ['nullable', 'string', 'max:2000'],
            'translations.km.meta_title' => ['nullable', 'string', 'max:255'],
            'translations.km.meta_description' => ['nullable', 'string', 'max:500'],
            'translations.en' => ['required', 'array'],
            'translations.en.name' => ['required', 'string', 'max:255'],
            'translations.en.slug' => $this->localizedSlugRules('dealer_translations', 'dealer_id', 'en', $id),
            'translations.en.address' => ['required', 'string', 'max:1000'],
            'translations.en.working_hours' => ['nullable', 'string', 'max:255'],
            'translations.en.notes' => ['nullable', 'string', 'max:2000'],
            'translations.en.meta_title' => ['nullable', 'string', 'max:255'],
            'translations.en.meta_description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
