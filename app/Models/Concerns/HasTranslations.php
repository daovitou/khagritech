<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * Bilingual translation lookup with graceful fallback between km and en.
 */
trait HasTranslations
{
    /**
     * Get the translation model for the requested locale, falling back to the alternate locale.
     */
    public function translation(?string $locale = null): ?Model
    {
        $targetLocale = in_array($locale, ['km', 'en'], true)
            ? $locale
            : (in_array(app()->getLocale(), ['km', 'en'], true) ? app()->getLocale() : 'en');

        /** @var Collection<int, Model> $translations */
        $translations = $this->getRelationValue('translations') ?? $this->translations()->get();

        $exact = $translations->firstWhere('locale', $targetLocale);
        if ($exact !== null) {
            return $exact;
        }

        $fallbackLocale = $targetLocale === 'km' ? 'en' : 'km';

        return $translations->firstWhere('locale', $fallbackLocale) ?? $translations->first();
    }

    /**
     * Get a translated attribute value with non-empty fallback to the alternate locale.
     */
    public function translated(string $field, ?string $locale = null): mixed
    {
        $targetLocale = in_array($locale, ['km', 'en'], true)
            ? $locale
            : (in_array(app()->getLocale(), ['km', 'en'], true) ? app()->getLocale() : 'en');

        /** @var Collection<int, Model> $translations */
        $translations = $this->getRelationValue('translations') ?? $this->translations()->get();

        $primary = $translations->firstWhere('locale', $targetLocale);
        $primaryValue = $primary?->getAttribute($field);

        if ($primaryValue !== null && $primaryValue !== '') {
            return $primaryValue;
        }

        $fallbackLocale = $targetLocale === 'km' ? 'en' : 'km';
        $fallback = $translations->firstWhere('locale', $fallbackLocale);

        return $fallback?->getAttribute($field);
    }

    /**
     * Build a map of locale => translation data keyed by 'km' and 'en'.
     *
     * @param  list<string>  $fields
     * @return array{km: array<string, mixed>, en: array<string, mixed>}
     */
    public function translationsMap(array $fields): array
    {
        /** @var Collection<int, Model> $translations */
        $translations = $this->getRelationValue('translations') ?? $this->translations()->get();

        $result = ['km' => [], 'en' => []];

        foreach (['km', 'en'] as $loc) {
            $row = $translations->firstWhere('locale', $loc);
            $mapped = [];
            foreach ($fields as $field) {
                $mapped[$field] = $row?->getAttribute($field) ?? '';
            }
            $result[$loc] = $mapped;
        }

        return $result;
    }

    /**
     * Define the model's translations relation.
     *
     * @return HasMany<covariant Model, $this>
     */
    abstract public function translations(): HasMany;
}
