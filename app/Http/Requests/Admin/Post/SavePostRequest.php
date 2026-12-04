<?php

namespace App\Http\Requests\Admin\Post;

use App\Http\Requests\Concerns\HasTranslationSlugRules;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePostRequest extends FormRequest
{
    use HasTranslationSlugRules;

    public function authorize(): bool
    {
        $user = $this->user();
        $action = $this->routeUuid() !== null ? 'posts.update' : 'posts.create';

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
            'category_id' => ['nullable', 'uuid', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'featured_image_id' => ['nullable', 'uuid', Rule::exists('media_assets', 'id')->whereNull('deleted_at')],
            'featured_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'post_type' => ['required', 'string', Rule::in(['news', 'agronomy_tip', 'field_visit', 'announcement'])],
            'status' => ['required', 'string', Rule::in(['draft', 'published', 'archived'])],
            'is_featured' => ['required', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'translations' => ['required', 'array'],
            'translations.km' => ['required', 'array'],
            'translations.km.title' => ['required', 'string', 'max:255'],
            'translations.km.slug' => $this->localizedSlugRules('post_translations', 'post_id', 'km', $id),
            'translations.km.excerpt' => ['nullable', 'string', 'max:1000'],
            'translations.km.content' => ['required', 'string', 'max:30000'],
            'translations.km.meta_title' => ['nullable', 'string', 'max:255'],
            'translations.km.meta_description' => ['nullable', 'string', 'max:500'],
            'translations.en' => ['required', 'array'],
            'translations.en.title' => ['required', 'string', 'max:255'],
            'translations.en.slug' => $this->localizedSlugRules('post_translations', 'post_id', 'en', $id),
            'translations.en.excerpt' => ['nullable', 'string', 'max:1000'],
            'translations.en.content' => ['required', 'string', 'max:30000'],
            'translations.en.meta_title' => ['nullable', 'string', 'max:255'],
            'translations.en.meta_description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
