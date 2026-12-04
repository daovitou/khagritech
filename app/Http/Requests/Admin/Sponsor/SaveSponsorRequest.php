<?php

namespace App\Http\Requests\Admin\Sponsor;

use App\Http\Requests\Concerns\HasTranslationSlugRules;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSponsorRequest extends FormRequest
{
    use HasTranslationSlugRules;

    public function authorize(): bool
    {
        $user = $this->user();
        $action = $this->routeUuid() !== null ? 'sponsors.update' : 'sponsors.create';

        return $user instanceof User && $user->allowsAbilityAndPermission($action);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'row_no' => ['required', 'integer', 'min:0', 'max:999999'],
            'name' => ['required', 'string', 'max:160'],
            'name_km' => ['nullable', 'string', 'max:160'],
            'logo_id' => ['nullable', 'uuid', Rule::exists('media_assets', 'id')->whereNull('deleted_at')],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
