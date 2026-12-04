<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use App\Models\HeroSlideTranslation;
use App\Models\Product;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        if (HeroSlide::withTrashed()->exists()) {
            return;
        }

        $firstProduct = Product::query()->active()->ordered()->first();

        $slides = [
            [
                'row_no' => 1,
                'slide_type' => 'hero',
                'product_id' => null,
                'cta_url' => '/products',
                'is_active' => true,
                'translations' => [
                    'en' => [
                        'badge' => 'Trusted Across Cambodia’s Agricultural Heartland',
                        'title' => 'Science-Backed Crop Nutrition for Abundant Harvests',
                        'subtitle' => 'High-efficiency NPK granules, bio-organic soil conditioners, and foliar micronutrients formulated for tropical rice, cassava, fruit orchards, and vegetables.',
                        'cta_label' => 'Explore Fertilizer Catalog',
                        'secondary_cta_label' => 'Request Agronomic Consultation',
                    ],
                    'km' => [
                        'badge' => 'ជម្រើសទុកចិត្តសម្រាប់វិស័យកសិកម្មកម្ពុជា',
                        'title' => 'អាហារូបត្ថម្ភដំណាំផ្អែកលើវិទ្យាសាស្ត្រ ដើម្បីទិន្នផលដំណាំខ្ពស់',
                        'subtitle' => 'ជី NPK គ្រាប់ប្រសិទ្ធភាពខ្ពស់ ជីសរីរាង្គកែលម្អដី និងមីក្រូសារធាតុចិញ្ចឹមបាញ់លើស្លឹក សម្រាប់ស្រូវ ដំឡូងមី ឈើហូបផ្លែ និងបន្លែ។',
                        'cta_label' => 'មើលកាតាឡុកជីកសិកម្ម',
                        'secondary_cta_label' => 'ស្នើសុំការប្រឹក្សាកសិកម្ម',
                    ],
                ],
            ],
            [
                'row_no' => 2,
                'slide_type' => $firstProduct ? 'product' : 'custom',
                'product_id' => $firstProduct?->id,
                'cta_url' => '/products',
                'is_active' => true,
                'translations' => [
                    'en' => [
                        'badge' => $firstProduct->npk_formula ?? 'Flagship Nutrition Formula',
                        'title' => 'Balanced Compound Granules for Stronger Root & Panicle Growth',
                        'subtitle' => 'Uniform prills engineered for steady nutrient release, higher tiller count, and improved grain filling in wet and dry seasons.',
                        'cta_label' => 'View Product Details',
                        'secondary_cta_label' => 'All Products',
                    ],
                    'km' => [
                        'badge' => $firstProduct->npk_formula ?? 'រូបមន្តជីពិសេស',
                        'title' => 'ជីគ្រាប់សមាសធាតុតុល្យភាព សម្រាប់ឫសរឹងមាំ និងគួរស្រូវធំល្អ',
                        'subtitle' => 'គ្រាប់ជីរលាយស្មើ ជួយឱ្យដំណាំបែកគុម្ពល្អ បង្កើនទម្ងន់គ្រាប់ និងធន់នឹងអាកាសធាតុប្រែប្រួល។',
                        'cta_label' => 'មើលព័ត៌មានលម្អិត',
                        'secondary_cta_label' => 'ផលិតផលទាំងអស់',
                    ],
                ],
            ],
            [
                'row_no' => 3,
                'slide_type' => 'custom',
                'product_id' => null,
                'cta_url' => '/case-studies',
                'is_active' => true,
                'translations' => [
                    'en' => [
                        'badge' => 'Verified Field Trials',
                        'title' => '+27% Average Yield Boost Across 120+ Provincial Farm Trials',
                        'subtitle' => 'Backed by hands-on soil pH diagnostics and seasonal agronomy support across rice, cassava, and fruit orchard zones.',
                        'cta_label' => 'Explore Field Trials',
                        'secondary_cta_label' => 'Find a Dealer',
                    ],
                    'km' => [
                        'badge' => 'លទ្ធផលពិសោធន៍ក្នុងចម្ការ',
                        'title' => 'កើនទិន្នផលជាមធ្យម +២៧% លើការពិសោធន៍ជាង ១២០ កសិដ្ឋាន',
                        'subtitle' => 'គាំទ្រដោយការវិភាគដី និងការប្រឹក្សាបច្ចេកទេសផ្ទាល់តាមតំបន់ដាំដុះស្រូវ ដំឡូងមី និងឈើហូបផ្លែ។',
                        'cta_label' => 'មើលលទ្ធផលពិសោធន៍',
                        'secondary_cta_label' => 'ស្វែងរកតំណាងចែកចាយ',
                    ],
                ],
            ],
        ];

        foreach ($slides as $data) {
            $slide = HeroSlide::query()->create([
                'row_no' => $data['row_no'],
                'slide_type' => $data['slide_type'],
                'product_id' => $data['product_id'],
                'cta_url' => $data['cta_url'],
                'is_active' => $data['is_active'],
            ]);

            foreach ($data['translations'] as $locale => $fields) {
                HeroSlideTranslation::query()->create([
                    'hero_slide_id' => $slide->id,
                    'locale' => $locale,
                    ...$fields,
                ]);
            }
        }
    }
}
