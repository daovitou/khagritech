<?php

namespace App\Http\Requests\Admin\SiteConfig;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSiteConfigRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User && $user->allowsAbilityAndPermission('settings.update');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'site_name_en' => ['required', 'string', 'max:120'],
            'site_name_km' => ['required', 'string', 'max:120'],
            'site_tagline_en' => ['nullable', 'string', 'max:255'],
            'site_tagline_km' => ['nullable', 'string', 'max:255'],
            'logo_id' => ['nullable', 'uuid', Rule::exists('media_assets', 'id')->whereNull('deleted_at')],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'show_theme_toggle' => ['required', 'boolean'],
            'show_language_switcher' => ['required', 'boolean'],
            'show_admin_button' => ['required', 'boolean'],
            'menu_items' => ['required', 'array', 'min:1'],
            'menu_items.*.key' => ['required', 'string', 'max:60'],
            'menu_items.*.label_en' => ['required', 'string', 'max:120'],
            'menu_items.*.label_km' => ['required', 'string', 'max:120'],
            'menu_items.*.href' => ['required', 'string', 'max:255'],
            'menu_items.*.visible' => ['required', 'boolean'],
            'footer_about_en' => ['nullable', 'string', 'max:1000'],
            'footer_about_km' => ['nullable', 'string', 'max:1000'],
            'footer_copyright_en' => ['nullable', 'string', 'max:255'],
            'footer_copyright_km' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:60'],
            'contact_email' => ['nullable', 'email', 'max:160'],
            'contact_telegram' => ['nullable', 'string', 'max:120'],
            'contact_address_en' => ['nullable', 'string', 'max:500'],
            'contact_address_km' => ['nullable', 'string', 'max:500'],
            'working_hours_en' => ['nullable', 'string', 'max:160'],
            'working_hours_km' => ['nullable', 'string', 'max:160'],
            'meta_title_en' => ['nullable', 'string', 'max:255'],
            'meta_title_km' => ['nullable', 'string', 'max:255'],
            'meta_description_en' => ['nullable', 'string', 'max:500'],
            'meta_description_km' => ['nullable', 'string', 'max:500'],
            'meta_keywords_en' => ['nullable', 'string', 'max:500'],
            'meta_keywords_km' => ['nullable', 'string', 'max:500'],
            'og_image_id' => ['nullable', 'uuid', Rule::exists('media_assets', 'id')->whereNull('deleted_at')],
            'og_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'robots_index' => ['required', 'boolean'],
        ];
    }
}
