<?php

namespace App\Http\Requests\Admin\Theme;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class UpdateThemeSettingRequest extends FormRequest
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
        $hexRule = ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'];

        return [
            'primary' => $hexRule,
            'primary_hover' => $hexRule,
            'primary_soft' => $hexRule,
            'primary_deep' => $hexRule,
            'accent' => $hexRule,
            'accent_hover' => $hexRule,
            'background' => $hexRule,
            'surface' => $hexRule,
            'border' => $hexRule,
            'text' => $hexRule,
            'dark_background' => $hexRule,
            'dark_surface' => $hexRule,
            'dark_border' => $hexRule,
        ];
    }
}
