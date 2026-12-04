<?php

namespace App\Http\Requests\Admin\DisplaySetting;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDisplaySettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User && $user->hasRole('super-admin');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'hero_max_slides' => ['required', 'integer', 'min:1', 'max:20'],
            'slideshow_autoplay' => ['required', 'boolean'],
            'slideshow_interval_ms' => ['required', 'integer', 'min:1500', 'max:20000'],
            'slideshow_pause_on_hover' => ['required', 'boolean'],
            'slideshow_show_controls' => ['required', 'boolean'],
            'sponsors_enabled' => ['required', 'boolean'],
            'sponsors_direction' => ['required', 'string', Rule::in(['ltr', 'rtl'])],
            'sponsors_speed_seconds' => ['required', 'integer', 'min:5', 'max:120'],
            'sponsors_pause_on_hover' => ['required', 'boolean'],
            'sponsors_max_items' => ['required', 'integer', 'min:1', 'max:50'],
            'home_featured_products_limit' => ['required', 'integer', 'min:1', 'max:12'],
            'home_latest_posts_limit' => ['required', 'integer', 'min:1', 'max:12'],
            'home_case_studies_limit' => ['required', 'integer', 'min:1', 'max:12'],
            'home_show_categories' => ['required', 'boolean'],
            'home_show_crops' => ['required', 'boolean'],
            'admin_sidebar_style' => ['nullable', 'string', Rule::in(['classic', 'kroma'])],
        ];
    }
}
