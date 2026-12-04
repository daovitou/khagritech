<?php

namespace App\Http\Requests\Admin\SocialLink;

use App\Http\Requests\Concerns\HasTranslationSlugRules;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSocialLinkRequest extends FormRequest
{
    use HasTranslationSlugRules;

    public function authorize(): bool
    {
        $user = $this->user();
        $action = $this->routeUuid() !== null ? 'social_links.update' : 'social_links.create';

        return $user instanceof User && $user->allowsAbilityAndPermission($action);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'row_no' => ['required', 'integer', 'min:0', 'max:999999'],
            'platform' => ['required', 'string', Rule::in(SocialLink::PLATFORMS)],
            'icon' => ['nullable', 'string', 'max:50', Rule::in(SocialLink::ICONS)],
            'icon_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'custom_icon_id' => ['nullable', 'uuid', Rule::exists('media_assets', 'id')->whereNull('deleted_at')],
            'custom_icon' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'label' => ['required', 'string', 'max:120'],
            'label_km' => ['nullable', 'string', 'max:120'],
            'url' => ['required', 'url', 'max:255'],
            'handle' => ['nullable', 'string', 'max:120'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
