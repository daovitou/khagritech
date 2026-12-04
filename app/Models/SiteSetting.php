<?php

namespace App\Models;

use App\Models\Concerns\HasStandardLifecycle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * @property array<string, mixed>|null $value
 */
class SiteSetting extends Model
{
    use HasStandardLifecycle;

    public const string THEME_KEY = 'theme_colors';

    public const string DISPLAY_KEY = 'display_settings';

    public const string SITE_CONFIG_KEY = 'site_config';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'row_no',
        'key',
        'value',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'row_no' => 'integer',
            'value' => 'array',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function defaultThemeColors(): array
    {
        return [
            'primary' => '#0f3d2e',
            'primary_hover' => '#14533c',
            'primary_soft' => '#1b6b4d',
            'primary_deep' => '#0a291f',
            'accent' => '#d99b26',
            'accent_hover' => '#b87e14',
            'background' => '#faf8f4',
            'surface' => '#ffffff',
            'border' => '#e3ded2',
            'text' => '#162019',
            'dark_background' => '#0b1510',
            'dark_surface' => '#101e17',
            'dark_border' => '#1f352a',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function themeColors(): array
    {
        $defaults = self::defaultThemeColors();

        if (! Schema::hasTable('site_settings')) {
            return $defaults;
        }

        $record = self::query()->where('key', self::THEME_KEY)->first();
        if (! $record instanceof self || $record->value === null) {
            return $defaults;
        }

        $merged = $defaults;
        foreach ($defaults as $key => $defaultHex) {
            $candidate = $record->value[$key] ?? null;
            if (is_string($candidate) && preg_match('/^#[0-9a-fA-F]{6}$/', $candidate) === 1) {
                $merged[$key] = strtolower($candidate);
            }
        }

        return $merged;
    }

    /**
     * @return array<string, int|bool|string>
     */
    public static function defaultDisplaySettings(): array
    {
        return [
            'hero_max_slides' => 5,
            'slideshow_autoplay' => true,
            'slideshow_interval_ms' => 5500,
            'slideshow_pause_on_hover' => true,
            'slideshow_show_controls' => true,
            'sponsors_enabled' => true,
            'sponsors_direction' => 'ltr',
            'sponsors_speed_seconds' => 32,
            'sponsors_pause_on_hover' => true,
            'sponsors_max_items' => 20,
            'home_featured_products_limit' => 6,
            'home_latest_posts_limit' => 3,
            'home_case_studies_limit' => 3,
            'home_show_categories' => true,
            'home_show_crops' => true,
            'admin_sidebar_style' => 'classic',
        ];
    }

    /**
     * @return array<string, int|bool|string>
     */
    public static function displaySettings(): array
    {
        $defaults = self::defaultDisplaySettings();

        if (! Schema::hasTable('site_settings')) {
            return $defaults;
        }

        $record = self::query()->where('key', self::DISPLAY_KEY)->first();
        if (! $record instanceof self || $record->value === null) {
            return $defaults;
        }

        $merged = $defaults;
        foreach ($defaults as $key => $defaultVal) {
            if (! array_key_exists($key, $record->value)) {
                continue;
            }
            $val = $record->value[$key];
            if (is_bool($defaultVal)) {
                $merged[$key] = (bool) $val;
            } elseif (is_int($defaultVal) && is_numeric($val)) {
                $merged[$key] = (int) $val;
            } elseif (is_string($defaultVal) && is_string($val)) {
                $merged[$key] = $val;
            }
        }

        return $merged;
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultSiteConfig(): array
    {
        return [
            'site_name_en' => 'Bong Din Agro',
            'site_name_km' => 'បង ឌីន អាហ្គ្រោ',
            'site_tagline_en' => 'Precision Crop Nutrition & Sustainable Soil Health',
            'site_tagline_km' => 'អាហារូបត្ថម្ភដំណាំ និងសុខភាពដីប្រកបដោយចីរភាព',
            'logo_id' => null,
            'logo_url' => null,
            'show_theme_toggle' => true,
            'show_language_switcher' => true,
            'show_admin_button' => true,
            'menu_items' => [
                ['key' => 'home', 'label_en' => 'Home', 'label_km' => 'ទំព័រដើម', 'href' => '/', 'visible' => true],
                ['key' => 'about', 'label_en' => 'About Us', 'label_km' => 'អំពីយើង', 'href' => '/about', 'visible' => true],
                ['key' => 'products', 'label_en' => 'Products', 'label_km' => 'ផលិតផល', 'href' => '/products', 'visible' => true],
                ['key' => 'news', 'label_en' => 'News & Tips', 'label_km' => 'ព័ត៌មាន និងគន្លឹះ', 'href' => '/news', 'visible' => true],
                ['key' => 'case_studies', 'label_en' => 'Field Trials', 'label_km' => 'លទ្ធផលពិសោធន៍', 'href' => '/case-studies', 'visible' => true],
                ['key' => 'dealers', 'label_en' => 'Dealers', 'label_km' => 'តំណាងចែកចាយ', 'href' => '/dealers', 'visible' => true],
                ['key' => 'contact', 'label_en' => 'Contact', 'label_km' => 'ទំនាក់ទំនង', 'href' => '/contact', 'visible' => true],
            ],
            'footer_about_en' => 'High-efficiency NPK granules, bio-organic soil conditioners, and foliar micronutrients formulated for tropical rice, cassava, fruit orchards, and vegetables.',
            'footer_about_km' => 'ជី NPK គ្រាប់ប្រសិទ្ធភាពខ្ពស់ ជីសរីរាង្គកែលម្អដី និងមីក្រូសារធាតុចិញ្ចឹមបាញ់លើស្លឹក សម្រាប់ស្រូវ ដំឡូងមី ឈើហូបផ្លែ និងបន្លែ។',
            'footer_copyright_en' => 'Bong Din Agro. Precision Crop Nutrition & Sustainable Soil Health.',
            'footer_copyright_km' => 'បង ឌីន អាហ្គ្រោ។ អាហារូបត្ថម្ភដំណាំ និងសុខភាពដីប្រកបដោយចីរភាព។',
            'contact_phone' => '+855 23 900 111',
            'contact_email' => 'info@bongdinagro.com',
            'contact_telegram' => '@bongdinagro_hq',
            'contact_address_en' => 'Building 168, Russian Federation Blvd, Khan Sen Sok, Phnom Penh, Cambodia.',
            'contact_address_km' => 'អគារលេខ ១៦៨ មហាវិថីសហព័ន្ធរុស្ស៊ី ខណ្ឌសែនសុខ រាជធានីភ្នំពេញ ប្រទេសកម្ពុជា។',
            'working_hours_en' => 'Mon - Sat, 7:30 AM - 5:30 PM',
            'working_hours_km' => 'ច័ន្ទ - សៅរ៍, ៧:៣០ ព្រឹក - ៥:៣០ ល្ងាច',
            'meta_title_en' => 'Bong Din Agro | Precision Crop Nutrition & Fertilizers',
            'meta_title_km' => 'បង ឌីន អាហ្គ្រោ | ជីកសិកម្ម និងអាហារូបត្ថម្ភដំណាំ',
            'meta_description_en' => 'Science-backed NPK fertilizers, bio-organic soil conditioners, and agronomic advisory across Cambodia.',
            'meta_description_km' => 'ជី NPK កសិកម្មគុណភាពខ្ពស់ ជីសរីរាង្គកែលម្អដី និងការប្រឹក្សាកសិកម្មទូទាំងប្រទេសកម្ពុជា។',
            'meta_keywords_en' => 'fertilizer, NPK, crop nutrition, Cambodia agriculture, Bong Din Agro',
            'meta_keywords_km' => 'ជីកសិកម្ម, NPK, អាហារូបត្ថម្ភដំណាំ, កសិកម្មកម្ពុជា, បង ឌីន អាហ្គ្រោ',
            'og_image_id' => null,
            'og_image_url' => null,
            'robots_index' => true,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function siteConfig(): array
    {
        $defaults = self::defaultSiteConfig();

        if (! Schema::hasTable('site_settings')) {
            return $defaults;
        }

        $record = self::query()->where('key', self::SITE_CONFIG_KEY)->first();
        if (! $record instanceof self || $record->value === null) {
            return $defaults;
        }

        $merged = array_merge($defaults, $record->value);

        $logoId = is_string($merged['logo_id'] ?? null) ? $merged['logo_id'] : null;
        $ogImageId = is_string($merged['og_image_id'] ?? null) ? $merged['og_image_id'] : null;

        $merged['logo_url'] = $logoId ? MediaAsset::query()->find($logoId)?->url : null;
        $merged['og_image_url'] = $ogImageId ? MediaAsset::query()->find($ogImageId)?->url : null;

        return $merged;
    }
}
