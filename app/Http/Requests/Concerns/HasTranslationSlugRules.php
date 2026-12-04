<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

trait HasTranslationSlugRules
{
    /**
     * Build unique localized slug rule for km/en translation tables.
     *
     * @return list<mixed>
     */
    protected function localizedSlugRules(string $translationTable, string $foreignKey, string $locale, ?string $ignoreParentId = null): array
    {
        $uniqueRule = Rule::unique($translationTable, 'slug')->where('locale', $locale);

        if ($ignoreParentId !== null) {
            $uniqueRule->ignore($ignoreParentId, $foreignKey);
        }

        return [
            'required',
            'string',
            'max:255',
            'regex:/^[\pL\pN\pM\-]+$/u',
            $uniqueRule,
        ];
    }

    protected function routeUuid(): ?string
    {
        $id = $this->route('id') ?? $this->route('record');

        return is_string($id) ? $id : null;
    }
}
