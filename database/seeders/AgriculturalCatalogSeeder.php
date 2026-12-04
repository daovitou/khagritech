<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use App\Models\Category;
use App\Models\Crop;
use App\Models\Dealer;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class AgriculturalCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('email', 'admin@bongdinagro.com')->first();

        // 1. Categories
        $categoriesData = [
            [
                'row_no' => 1,
                'code' => 'CAT-NPK',
                'icon' => 'sprout',
                'km' => [
                    'name' => 'ជីគ្រាប់ NPK ទូទៅ',
                    'slug' => 'npk-granular-fertilizers-km',
                    'description' => 'ជីគ្រាប់រូបមន្តសមតុល្យសម្រាប់បង្កើនការលូតលាស់ឫស ដើម និងគ្រាប់ផល។',
                    'meta_title' => 'ជីគ្រាប់ NPK | បងដី អាហ្គ្រោ',
                    'meta_description' => 'ជីគ្រាប់ NPK គុណភាពខ្ពស់សម្រាប់កសិកម្មកម្ពុជា។',
                ],
                'en' => [
                    'name' => 'Granular NPK Fertilizers',
                    'slug' => 'granular-npk-fertilizers',
                    'description' => 'Balanced compound granules engineered for steady nutrient release across Cambodian soils.',
                    'meta_title' => 'Granular NPK Fertilizers | Bong Din Agro',
                    'meta_description' => 'High-efficiency compound NPK fertilizers for rice, maize, and industrial crops.',
                ],
            ],
            [
                'row_no' => 2,
                'code' => 'CAT-BIO',
                'icon' => 'leaf',
                'km' => [
                    'name' => 'ជីសរីរាង្គ និងកែលម្អដី',
                    'slug' => 'bio-organic-soil-conditioners-km',
                    'description' => 'ជួយស្តារជីជាតិដី បង្កើនអតិសុខុមប្រាណមានប្រយោជន៍ និងរក្សាសំណើមដី។',
                    'meta_title' => 'ជីសរីរាង្គកែលម្អដី | បងដី អាហ្គ្រោ',
                    'meta_description' => 'ជីសរីរាង្គ Humic និងជីកែលម្អដីសម្រាប់កសិកម្មចីរភាព។',
                ],
                'en' => [
                    'name' => 'Bio-Organic & Soil Conditioners',
                    'slug' => 'bio-organic-soil-conditioners',
                    'description' => 'Humic-enriched organic pellets that rebuild soil structure, pH balance, and microbial vitality.',
                    'meta_title' => 'Bio-Organic & Soil Conditioners | Bong Din Agro',
                    'meta_description' => 'Soil restoration and organic nutrition programs for long-term farm productivity.',
                ],
            ],
            [
                'row_no' => 3,
                'code' => 'CAT-FOLIAR',
                'icon' => 'droplets',
                'km' => [
                    'name' => 'ជីរលាយទឹក និងបំប៉នស្លឹក',
                    'slug' => 'water-soluble-foliar-km',
                    'description' => 'ជីរលាយទឹក ១០០% សម្រាប់ប្រព័ន្ធស្រោចស្រពដំណក់ទឹក និងបាញ់លើស្លឹក។',
                    'meta_title' => 'ជីបំប៉នស្លឹក និងរលាយទឹក | បងដី អាហ្គ្រោ',
                    'meta_description' => 'ជីរលាយទឹករហ័សសម្រាប់បង្កើនផ្កា និងគុណភាពផ្លែឈើ។',
                ],
                'en' => [
                    'name' => 'Water-Soluble & Foliar Boosters',
                    'slug' => 'water-soluble-foliar-boosters',
                    'description' => '100% water-soluble formulas for drip fertigation and rapid foliar absorption.',
                    'meta_title' => 'Water-Soluble & Foliar Boosters | Bong Din Agro',
                    'meta_description' => 'Fast-acting foliar and drip irrigation nutrients for orchards and vegetables.',
                ],
            ],
            [
                'row_no' => 4,
                'code' => 'CAT-MICRO',
                'icon' => 'flask',
                'km' => [
                    'name' => 'សារធាតុបន្ទាប់បន្សំ និងមីក្រូសារធាតុ',
                    'slug' => 'micronutrients-root-enhancers-km',
                    'description' => 'ផ្គត់ផ្គង់ជាតិស័ង្កសី បូរ៉ុន កាល់ស្យូម និងម៉ាញ៉េស្យូម ការពារជ្រុះផ្កានិងផ្លែ។',
                    'meta_title' => 'មីក្រូសារធាតុ និងថ្នាំជំនួយឫស | បងដី អាហ្គ្រោ',
                    'meta_description' => 'Chelated micronutrients and calcium-boron enhancers.',
                ],
                'en' => [
                    'name' => 'Micronutrients & Root Enhancers',
                    'slug' => 'micronutrients-root-enhancers',
                    'description' => 'Chelated Zinc, Boron, Calcium, and Magnesium formulations preventing blossom drop and deficiencies.',
                    'meta_title' => 'Micronutrients & Root Enhancers | Bong Din Agro',
                    'meta_description' => 'Targeted secondary and micronutrient blends for high-value crops.',
                ],
            ],
        ];

        $categoryMap = [];
        foreach ($categoriesData as $catItem) {
            $category = Category::query()->updateOrCreate(
                ['code' => $catItem['code']],
                [
                    'row_no' => $catItem['row_no'],
                    'icon' => $catItem['icon'],
                    'is_active' => true,
                ],
            );
            foreach (['km', 'en'] as $loc) {
                $category->translations()->updateOrCreate(['locale' => $loc], $catItem[$loc]);
            }
            $categoryMap[$catItem['code']] = $category;
        }

        // 2. Crops
        $cropsData = [
            [
                'key' => 'rice',
                'row_no' => 1,
                'season_type' => 'Wet & Dry Season',
                'km' => [
                    'name' => 'ស្រូវក្រអូប និងស្រូវស្រាល',
                    'slug' => 'jasmine-rice-km',
                    'summary' => 'កម្មវិធីបំប៉នដំណាំស្រូវចាប់ពីដំណាក់កាលសាបព្រួស បែកគុម្ព រហូតដល់ចេញផ្កា និងដាក់គ្រាប់។',
                    'growth_stages_guide' => 'ដំណាក់កាលទ្រាប់បាត (០-១៥ ថ្ងៃ)៖ ប្រើ NPK 16-16-8+TE ១៥០ គ.ក្រ/ហិកតា។ បែកគុម្ព (២៥-៣៥ ថ្ងៃ)៖ បន្ថែម 20-20-15+S។ ពេលស្រូវផើម (៤៥-៥៥ ថ្ងៃ)៖ បន្ថែមប៉ូតាស្យូមខ្ពស់។',
                ],
                'en' => [
                    'name' => 'Jasmine & Paddy Rice',
                    'slug' => 'jasmine-paddy-rice',
                    'summary' => 'Complete paddy nutrition from basal establishment and tillering to panicle initiation and grain filling.',
                    'growth_stages_guide' => 'Basal (0-15 DAT): Apply NPK 16-16-8+TE at 150 kg/ha. Active Tillering (25-35 DAT): Top-dress with NPK 20-20-15+S. Panicle Initiation (45-55 DAT): Apply high-potash finish.',
                ],
            ],
            [
                'key' => 'cassava',
                'row_no' => 2,
                'season_type' => 'Annual Upland',
                'km' => [
                    'name' => 'ដំឡូងមី',
                    'slug' => 'cassava-km',
                    'summary' => 'ផ្តោតលើការបង្កើនមើមធំ រឹងមាំ និងបង្កើនកម្រិតម្សៅក្នុងមើម។',
                    'growth_stages_guide' => 'អាយុ ១ ខែ៖ ប្រើ NPK 15-15-15+BioHumic ២០០ គ.ក្រ/ហិកតា។ អាយុ ៣ ខែ៖ ប្រើរូបមន្តប៉ូតាស្យូមខ្ពស់ ដើម្បីបង្កើនទម្ងន់មើម និងជាតិម្សៅ។',
                ],
                'en' => [
                    'name' => 'Cassava',
                    'slug' => 'cassava',
                    'summary' => 'Focused on early root tuberization, drought resilience, and higher starch percentage at harvest.',
                    'growth_stages_guide' => 'Month 1: Apply NPK 15-15-15+BioHumic at 200 kg/ha. Month 3: Side-dress with potash-rich blend for tuber bulking and starch accumulation.',
                ],
            ],
            [
                'key' => 'orchard',
                'row_no' => 3,
                'season_type' => 'Perennial Orchard',
                'km' => [
                    'name' => 'ចម្ការស្វាយ ទុរេន និងមៀន',
                    'slug' => 'mango-durian-orchards-km',
                    'summary' => 'កម្មវិធីថែទាំដើមឈើហូបផ្លែ ជំរុញផ្កា ការពារជ្រុះផ្លែខ្ចី និងបង្កើនរសជាតិផ្អែម។',
                    'growth_stages_guide' => 'ក្រោយប្រមូលផល៖ ស្តារដើមដោយ 16-16-8+TE និងជីសរីរាង្គ។ មុនចេញផ្កា និងដាក់ផ្លែ៖ ប្រើ 12-6-36+TE តាមប្រព័ន្ធទឹក។',
                ],
                'en' => [
                    'name' => 'Mango, Durian & Longan Orchards',
                    'slug' => 'mango-durian-orchards',
                    'summary' => 'Orchard recovery, flower induction, fruit retention, and Brix sweetness enhancement.',
                    'growth_stages_guide' => 'Post-harvest recovery: NPK 16-16-8+TE + Humic Bio Granular. Fruit bulking & ripening: Fertigate with Soluble 12-6-36+TE.',
                ],
            ],
            [
                'key' => 'maize',
                'row_no' => 4,
                'season_type' => 'Rainy & Transition',
                'km' => [
                    'name' => 'ពោតក្រហម និងពោតដំណើប',
                    'slug' => 'maize-corn-km',
                    'summary' => 'ជួយឱ្យដើមពោតរឹងមាំ ផ្លែពេញក្បាល និងធន់នឹងគ្រោះរាំងស្ងួត។',
                    'growth_stages_guide' => 'ដាំដំបូង៖ ប្រើ 16-16-8+TE។ អាយុ ២៥-៣០ ថ្ងៃ៖ បន្ថែម 46-0-0 Slow Release ឬ 20-20-15+S។',
                ],
                'en' => [
                    'name' => 'Red & Sweet Maize',
                    'slug' => 'maize-corn',
                    'summary' => 'Supports vigorous stalk strength, full cob fill to the tip, and improved drought tolerance.',
                    'growth_stages_guide' => 'Planting basal: NPK 16-16-8+TE. V6 knee-high stage (25-30 DAS): Side-dress with 20-20-15+S or Slow-Release Urea.',
                ],
            ],
            [
                'key' => 'vegetables',
                'row_no' => 5,
                'season_type' => 'Year-round Intensive',
                'km' => [
                    'name' => 'បន្លែស្លឹក និងបន្លែផ្លែ',
                    'slug' => 'vegetables-km',
                    'summary' => 'ជីរលាយទឹករហ័ស និងសារធាតុចិញ្ចឹមស្អាតសម្រាប់បន្លែសុវត្ថិភាព។',
                    'growth_stages_guide' => 'ស្រោចតាមប្រព័ន្ធដំណក់ទឹករៀងរាល់ ៥-៧ ថ្ងៃម្តងជាមួយ 12-6-36+TE ឬបាញ់ស្លឹកក្នុងកម្រិត ២៥-៣០ ក្រាម/ទឹក ២០ លីត្រ។',
                ],
                'en' => [
                    'name' => 'Leafy & Fruiting Vegetables',
                    'slug' => 'vegetables',
                    'summary' => 'Clean, fast-dissolving nutrient programs tailored for high-turnover market vegetables.',
                    'growth_stages_guide' => 'Drip fertigate every 5-7 days or foliar spray at 25-30g per 20L water during flowering and fruiting.',
                ],
            ],
        ];

        $cropMap = [];
        foreach ($cropsData as $cropItem) {
            $crop = Crop::query()
                ->whereHas('translations', fn ($q) => $q->where('slug', $cropItem['en']['slug']))
                ->first();

            if ($crop === null) {
                $crop = Crop::query()->create([
                    'row_no' => $cropItem['row_no'],
                    'season_type' => $cropItem['season_type'],
                    'is_active' => true,
                ]);
            } else {
                $crop->update([
                    'row_no' => $cropItem['row_no'],
                    'season_type' => $cropItem['season_type'],
                    'is_active' => true,
                ]);
            }

            foreach (['km', 'en'] as $loc) {
                $crop->translations()->updateOrCreate(['locale' => $loc], $cropItem[$loc]);
            }
            $cropMap[$cropItem['key']] = $crop;
        }

        // 3. Products
        $productsData = [
            [
                'row_no' => 1,
                'sku' => 'BDA-NPK-16168',
                'category' => 'CAT-NPK',
                'crops' => ['rice', 'maize', 'orchard'],
                'npk_formula' => '16-16-8 + 13S + TE',
                'formulation_type' => 'granular',
                'is_featured' => true,
                'packaging_variants' => [
                    ['size' => '50', 'unit' => 'kg', 'sku_suffix' => '50KG', 'price_note' => 'Standard Farmer Bag'],
                    ['size' => '25', 'unit' => 'kg', 'sku_suffix' => '25KG', 'price_note' => 'Easy Carry Bag'],
                ],
                'nutrients' => [
                    ['symbol' => 'N', 'name_en' => 'Total Nitrogen', 'name_km' => 'អាសូតសរុប', 'percentage' => '16.0%'],
                    ['symbol' => 'P2O5', 'name_en' => 'Available Phosphorus', 'name_km' => 'ផូស្វ័ររលាយ', 'percentage' => '16.0%'],
                    ['symbol' => 'K2O', 'name_en' => 'Soluble Potassium', 'name_km' => 'ប៉ូតាស្យូម', 'percentage' => '8.0%'],
                    ['symbol' => 'S', 'name_en' => 'Sulfur', 'name_km' => 'ស្ពាន់ធ័រ', 'percentage' => '13.0%'],
                    ['symbol' => 'Zn+B', 'name_en' => 'Zinc & Boron (TE)', 'name_km' => 'ស័ង្កសី និងបូរ៉ុន', 'percentage' => '0.3%'],
                ],
                'application_schedules' => [
                    [
                        'stage_en' => 'Basal / Transplanting (0–15 Days)',
                        'stage_km' => 'ដាក់ទ្រាប់បាត / ស្ទូងដំបូង (០-១៥ ថ្ងៃ)',
                        'dosage' => '150–200 kg/ha',
                        'method_en' => 'Broadcast evenly before final harrowing or incorporate near root zone.',
                        'method_km' => 'បាចឱ្យស្មើមុនពេលភ្ជួររាស់ចុងក្រោយ ឬកប់ជិតគល់ដំណាំ។',
                    ],
                    [
                        'stage_en' => 'Early Vegetative Recovery (20–25 Days)',
                        'stage_km' => 'ដំណាក់កាលលូតលាស់ដំបូង (២០-២៥ ថ្ងៃ)',
                        'dosage' => '100–125 kg/ha',
                        'method_en' => 'Top-dress onto moist soil with shallow standing water (2–3 cm).',
                        'method_km' => 'បាចលើដីសើម ឬមានទឹករាក់ៗ ២-៣ សង់ទីម៉ែត្រ។',
                    ],
                ],
                'km' => [
                    'name' => 'បងដី ប្រូ-ហ្គ្រូ 16-16-8+TE',
                    'slug' => 'bong-din-pro-grow-16-16-8-km',
                    'short_description' => 'ជីគ្រាប់ពហុសារធាតុ ជួយបង្កើនឫសស និងពន្លកបែកគុម្ពលឿនសម្រាប់ស្រូវ និងពោត។',
                    'description' => 'ជីគ្រាប់ បងដី ប្រូ-ហ្គ្រូ 16-16-8+TE ត្រូវបានផលិតឡើងដោយបច្ចេកវិទ្យាគ្រាប់តែមួយ (Compound Granule) ដែលគ្រាប់នីមួយៗផ្ទុកសារធាតុចិញ្ចឹមស្មើគ្នា មិនកកដុំ និងរលាយសមស្របតាមតម្រូវការឫសដំណាំ។',
                    'usage_instructions' => 'ប្រើ ១៥០ ទៅ ២០០ គីឡូក្រាមក្នុង ១ ហិកតា នៅពេលដាក់ទ្រាប់បាត ឬដំណាក់កាលដំបូង។ ចៀសវាងការបាចពេលដីស្ងួតខ្លាំង។',
                    'safety_precautions' => 'រក្សាទុកក្នុងឃ្លាំងស្ងួត មានខ្យល់ចេញចូលល្អ និងឆ្ងាយពីដៃកុមារ។ លាងដៃជាមួយសាប៊ូក្រោយពេលប្រើប្រាស់។',
                ],
                'en' => [
                    'name' => 'Bong Din Pro-Grow 16-16-8+TE',
                    'slug' => 'bong-din-pro-grow-16-16-8',
                    'short_description' => 'Uniform compound NPK + Sulfur & Trace Elements for rapid root establishment and vigorous tillering.',
                    'description' => 'Bong Din Pro-Grow 16-16-8+TE combines Nitrogen, Phosphorus, Potassium, Sulfur, and chelated Zinc/Boron in every uniform granule, preventing nutrient segregation and ensuring fast early crop vigor.',
                    'usage_instructions' => 'Apply 150–200 kg/ha as basal or early vegetative dressing. Best applied onto moist soil or shallow paddy water.',
                    'safety_precautions' => 'Store in a cool, dry warehouse away from direct sunlight and moisture. Keep out of reach of children and livestock.',
                ],
            ],
            [
                'row_no' => 2,
                'sku' => 'BDA-NPK-202015',
                'category' => 'CAT-NPK',
                'crops' => ['rice', 'maize', 'cassava'],
                'npk_formula' => '20-20-15 + 5S + MgO',
                'formulation_type' => 'granular',
                'is_featured' => true,
                'packaging_variants' => [
                    ['size' => '50', 'unit' => 'kg', 'sku_suffix' => '50KG', 'price_note' => 'Commercial Sack'],
                    ['size' => '25', 'unit' => 'kg', 'sku_suffix' => '25KG', 'price_note' => 'Mid Pack'],
                ],
                'nutrients' => [
                    ['symbol' => 'N', 'name_en' => 'Nitrogen', 'name_km' => 'អាសូត', 'percentage' => '20.0%'],
                    ['symbol' => 'P2O5', 'name_en' => 'Phosphorus', 'name_km' => 'ផូស្វ័រ', 'percentage' => '20.0%'],
                    ['symbol' => 'K2O', 'name_en' => 'Potassium', 'name_km' => 'ប៉ូតាស្យូម', 'percentage' => '15.0%'],
                    ['symbol' => 'MgO', 'name_en' => 'Magnesium Oxide', 'name_km' => 'ម៉ាញ៉េស្យូម', 'percentage' => '2.0%'],
                ],
                'application_schedules' => [
                    [
                        'stage_en' => 'Active Tillering / V6 Maize (25–35 Days)',
                        'stage_km' => 'ដំណាក់កាលបែកគុម្ពខ្លាំង (២៥-៣៥ ថ្ងៃ)',
                        'dosage' => '150–180 kg/ha',
                        'method_en' => 'Broadcast or side-dress 5–8 cm from plant base.',
                        'method_km' => 'បាច ឬដាក់ចន្លោះជួរចម្ងាយ ៥-៨ ស.ម ពីគល់។',
                    ],
                ],
                'km' => [
                    'name' => 'បងដី ផៅវើ-យៀល 20-20-15+MgO',
                    'slug' => 'bong-din-power-yield-20-20-15-km',
                    'short_description' => 'រូបមន្តសារធាតុចិញ្ចឹមខ្ពស់សម្រាប់បង្កើនគុម្ព រុក្ខជាតិបៃតងខ្ចី និងបង្កើនទម្ងន់ផល។',
                    'description' => 'ផ្សំឡើងសម្រាប់ដំណាំស្រូវ ពោត និងដំឡូងមីដែលត្រូវការកម្លាំងលូតលាស់លឿន និងក្លរ៉ូភីលខ្ពស់ ជាមួយម៉ាញ៉េស្យូមជួយបង្កើនការធ្វើរស្មីសំយោគ។',
                    'usage_instructions' => 'ប្រើ ១៥០-១៨០ គ.ក្រ/ហិកតា នៅដំណាក់កាលលូតលាស់កណ្តាល។',
                    'safety_precautions' => 'បិទមាត់បាវឱ្យជិតក្រោយប្រើរួច ដើម្បីការពារសំណើម។',
                ],
                'en' => [
                    'name' => 'Bong Din Power-Yield 20-20-15+MgO',
                    'slug' => 'bong-din-power-yield-20-20-15',
                    'short_description' => 'High-analysis compound NPK enriched with Magnesium for dense canopy growth and heavy panicles.',
                    'description' => 'Formulated for intensive paddy, maize, and cassava production where rapid vegetative biomass and deep green chlorophyll activity drive maximum yield potential.',
                    'usage_instructions' => 'Apply 150–180 kg/ha during peak vegetative and tillering stages.',
                    'safety_precautions' => 'Reseal open bags tightly to prevent caking in humid weather.',
                ],
            ],
            [
                'row_no' => 3,
                'sku' => 'BDA-BIO-HUMIC',
                'category' => 'CAT-BIO',
                'crops' => ['rice', 'cassava', 'orchard', 'vegetables'],
                'npk_formula' => 'OM 45% + Humic 12% + 5-3-5',
                'formulation_type' => 'organic_pellet',
                'is_featured' => true,
                'packaging_variants' => [
                    ['size' => '25', 'unit' => 'kg', 'sku_suffix' => '25KG', 'price_note' => 'Organic Pellet Bag'],
                    ['size' => '50', 'unit' => 'kg', 'sku_suffix' => '50KG', 'price_note' => 'Estate Bulk Bag'],
                ],
                'nutrients' => [
                    ['symbol' => 'OM', 'name_en' => 'Organic Matter', 'name_km' => 'សារធាតុសរីរាង្គ', 'percentage' => '45.0%'],
                    ['symbol' => 'HA', 'name_en' => 'Humic & Fulvic Acid', 'name_km' => 'អាស៊ីតហ៊ុយមិក', 'percentage' => '12.0%'],
                    ['symbol' => 'NPK', 'name_en' => 'Balanced Organic NPK', 'name_km' => 'NPK សរីរាង្គ', 'percentage' => '5-3-5'],
                ],
                'application_schedules' => [
                    [
                        'stage_en' => 'Soil Preparation / Pre-Planting',
                        'stage_km' => 'មុនដាំ ឬភ្ជួរលប់ដី',
                        'dosage' => '250–400 kg/ha',
                        'method_en' => 'Incorporate into topsoil or around orchard drip line.',
                        'method_km' => 'ភ្ជួរលប់ចូលដីស្រទាប់លើ ឬរោយជុំវិញគល់ឈើហូបផ្លែ។',
                    ],
                ],
                'km' => [
                    'name' => 'បងដី ជីវៈ-ហ៊ុយមិក កែលម្អដីសរីរាង្គ',
                    'slug' => 'bong-din-bio-humic-pellet-km',
                    'short_description' => 'ជីគ្រាប់សរីរាង្គលាយអាស៊ីតហ៊ុយមិក បំបាត់ដីរឹង ជូរ និងជួយឱ្យដីផុសល្អ។',
                    'description' => 'ជួយកែលម្អរចនាសម្ព័ន្ធដីដែលខ្សោះជីជាតិ បង្កើនសមត្ថភាពស្រូបយកជីគីមីបានល្អជាងមុន និងជំរុញឫសតូចៗដុះច្រើន។',
                    'usage_instructions' => 'អាចប្រើទោល ឬលាយជាមួយជីគីមី NPK ដើម្បីកាត់បន្ថយការបាត់បង់ជីក្នុងដី។',
                    'safety_precautions' => 'សុវត្ថិភាពខ្ពស់សម្រាប់បរិស្ថាន និងប្រភពទឹក។ រក្សាទុកក្នុងទីម្លប់។',
                ],
                'en' => [
                    'name' => 'Bong Din Bio-Humic Soil Conditioner',
                    'slug' => 'bong-din-bio-humic-soil-conditioner',
                    'short_description' => 'Organic-mineral pellets with 12% Humic Acid that unlock fixed soil nutrients and boost root mass.',
                    'description' => 'Designed to restore compacted or acidic soils, improve cation exchange capacity (CEC), and reduce chemical fertilizer leaching by up to 25%.',
                    'usage_instructions' => 'Apply 250–400 kg/ha at land preparation or blend 1:2 with compound NPK granules.',
                    'safety_precautions' => 'Eco-friendly organic pellet; store dry under cover.',
                ],
            ],
            [
                'row_no' => 4,
                'sku' => 'BDA-WSF-12636',
                'category' => 'CAT-FOLIAR',
                'crops' => ['orchard', 'vegetables', 'cassava'],
                'npk_formula' => '12-6-36 + 2MgO + TE',
                'formulation_type' => 'water_soluble',
                'is_featured' => true,
                'packaging_variants' => [
                    ['size' => '5', 'unit' => 'kg', 'sku_suffix' => '5KG', 'price_note' => 'Foil Pouch'],
                    ['size' => '25', 'unit' => 'kg', 'sku_suffix' => '25KG', 'price_note' => 'Fertigation Sack'],
                ],
                'nutrients' => [
                    ['symbol' => 'N', 'name_en' => 'Nitrate & Ammonium N', 'name_km' => 'អាសូតរលាយរហ័ស', 'percentage' => '12.0%'],
                    ['symbol' => 'P2O5', 'name_en' => 'Water-Soluble P', 'name_km' => 'ផូស្វ័ររលាយទឹក', 'percentage' => '6.0%'],
                    ['symbol' => 'K2O', 'name_en' => 'High-Purity Potassium', 'name_km' => 'ប៉ូតាស្យូមសុទ្ធ', 'percentage' => '36.0%'],
                    ['symbol' => 'TE', 'name_en' => 'EDTA Chelated B, Zn, Fe, Mn', 'name_km' => 'មីក្រូសារធាតុ EDTA', 'percentage' => '0.5%'],
                ],
                'application_schedules' => [
                    [
                        'stage_en' => 'Fruit Bulking & Ripening',
                        'stage_km' => 'ដំណាក់កាលពង្រីកផ្លែ និងបង្កើនជាតិស្ករ',
                        'dosage' => '5–8 kg/ha via drip or 30g/20L foliar',
                        'method_en' => 'Apply every 7–10 days during fruit enlargement until 2 weeks pre-harvest.',
                        'method_km' => 'ស្រោចតាមប្រព័ន្ធទឹក ឬបាញ់លើស្លឹករៀងរាល់ ៧-១០ ថ្ងៃម្តង។',
                    ],
                ],
                'km' => [
                    'name' => 'បងដី ស្វីត-ហ្វ្រ៊ូត 12-6-36+TE (រលាយទឹក ១០០%)',
                    'slug' => 'bong-din-sweet-fruit-12-6-36-km',
                    'short_description' => 'ជីរលាយទឹកប៉ូតាស្យូមខ្ពស់ សម្រាប់ពង្រីកផ្លែ ផ្តល់ពណ៌ស្អាត និងរសជាតិផ្អែមដល់ស្វាយ ទុរេន និងបន្លែ។',
                    'description' => 'រលាយស្អាត ១០០% មិនកកស្ទះក្បាលបាញ់ទឹក ជួយបង្កើនទម្ងន់ផ្លែ ពណ៌សាច់ផ្លែ និងកាត់បន្ថយការប្រេះផ្លែ។',
                    'usage_instructions' => 'លាយទឹក ២៥-៣០ ក្រាម ក្នុងទឹក ២០ លីត្រ សម្រាប់បាញ់ស្លឹក ឬ ៥-៨ គ.ក្រ/ហិកតា តាមប្រព័ន្ធដំណក់ទឹក។',
                    'safety_precautions' => 'កុំបាញ់ពេលថ្ងៃត្រង់ក្តៅខ្លាំង។ បាញ់នៅពេលព្រឹកព្រលឹម ឬពេលល្ងាច។',
                ],
                'en' => [
                    'name' => 'Bong Din Sweet-Fruit 12-6-36+TE Soluble',
                    'slug' => 'bong-din-sweet-fruit-12-6-36',
                    'short_description' => '100% water-soluble high-potassium finisher for fruit sizing, skin color, and Brix sweetness.',
                    'description' => 'Zero-residue crystal NPK formulated for drip fertigation and foliar spraying in durian, mango, longan, and fruiting vegetables.',
                    'usage_instructions' => 'Foliar: 25–30g per 20L water. Drip fertigation: 5–8 kg/ha weekly during fruit sizing.',
                    'safety_precautions' => 'Spray during early morning or late afternoon. Do not mix with strong alkaline pesticides.',
                ],
            ],
            [
                'row_no' => 5,
                'sku' => 'BDA-UREA-4600',
                'category' => 'CAT-NPK',
                'crops' => ['rice', 'maize'],
                'npk_formula' => '46-0-0 + NBPT Stabilizer',
                'formulation_type' => 'granular',
                'is_featured' => false,
                'packaging_variants' => [
                    ['size' => '50', 'unit' => 'kg', 'sku_suffix' => '50KG', 'price_note' => 'Coated Blue Prill'],
                ],
                'nutrients' => [
                    ['symbol' => 'N', 'name_en' => 'Stabilized Nitrogen', 'name_km' => 'អាសូតថេរភាពខ្ពស់', 'percentage' => '46.0%'],
                ],
                'application_schedules' => [
                    [
                        'stage_en' => 'Mid-Tillering Nitrogen Boost',
                        'stage_km' => 'បំប៉នស្លឹក និងបែកគុម្ព',
                        'dosage' => '75–100 kg/ha',
                        'method_en' => 'Apply sparingly on drained or moist field.',
                        'method_km' => 'បាចស្តើងៗលើដីសើម។',
                    ],
                ],
                'km' => [
                    'name' => 'បងដី អ៊ុយរ៉េរលាយយឺត 46-0-0',
                    'slug' => 'bong-din-slow-urea-46-km',
                    'short_description' => 'ជីអាសូតស្រោបសារធាតុការពារការហួត កាត់បន្ថយការបាត់បង់អាសូតដល់ ៣០%។',
                    'description' => 'ជួយឱ្យដំណាំស្រូបយកអាសូតបានយូរ និងកាត់បន្ថយចំណាយរបស់កសិករ។',
                    'usage_instructions' => 'ប្រើ ៧៥-១០០ គ.ក្រ/ហិកតា តាមដំណាក់កាលត្រូវការអាសូត។',
                    'safety_precautions' => 'រក្សាទុកឆ្ងាយពីកំដៅ និងសំណើម។',
                ],
                'en' => [
                    'name' => 'Bong Din Stabilized Urea 46-0-0',
                    'slug' => 'bong-din-stabilized-urea-46',
                    'short_description' => 'NBPT-treated Nitrogen granules minimizing volatilization loss in hot tropical fields.',
                    'description' => 'Delivers sustained nitrogen availability over 4–5 weeks while reducing ammonia evaporation losses.',
                    'usage_instructions' => 'Apply 75–100 kg/ha during active vegetative leaf expansion.',
                    'safety_precautions' => 'Keep sealed and dry; avoid over-application near heading stage.',
                ],
            ],
            [
                'row_no' => 6,
                'sku' => 'BDA-MIC-CABOR',
                'category' => 'CAT-MICRO',
                'crops' => ['orchard', 'vegetables', 'rice'],
                'npk_formula' => 'Ca 12% + B 1.5% + Zn 1%',
                'formulation_type' => 'liquid',
                'is_featured' => false,
                'packaging_variants' => [
                    ['size' => '1', 'unit' => 'L', 'sku_suffix' => '1L', 'price_note' => 'HDPE Bottle'],
                    ['size' => '5', 'unit' => 'L', 'sku_suffix' => '5L', 'price_note' => 'Orchard Jerrycan'],
                ],
                'nutrients' => [
                    ['symbol' => 'Ca', 'name_en' => 'Chelated Calcium', 'name_km' => 'កាល់ស្យូម', 'percentage' => '12.0%'],
                    ['symbol' => 'B', 'name_en' => 'Soluble Boron', 'name_km' => 'បូរ៉ុន', 'percentage' => '1.5%'],
                    ['symbol' => 'Zn', 'name_en' => 'Chelated Zinc', 'name_km' => 'ស័ង្កសី', 'percentage' => '1.0%'],
                ],
                'application_schedules' => [
                    [
                        'stage_en' => 'Pre-Flowering & Petal Fall',
                        'stage_km' => 'មុនចេញផ្កា និងក្តិបផ្លែ',
                        'dosage' => '20–30 mL / 20L water',
                        'method_en' => 'Foliar mist onto flower clusters and young shoots.',
                        'method_km' => 'បាញ់ផ្សើមលើកញ្ចុំផ្កា និងស្លឹកខ្ចី។',
                    ],
                ],
                'km' => [
                    'name' => 'បងដី កាល់ស្យូម-បូរ៉ុន ការពារជ្រុះផ្កា និងផ្លែខ្ចី',
                    'slug' => 'bong-din-calcium-boron-liquid-km',
                    'short_description' => 'ជីទឹកកាល់ស្យូម-បូរ៉ុន ជួយឱ្យលម្អងផ្ការឹងមាំ ផ្លែជាប់ល្អ និងសំបកផ្លែក្រាស់ស្អាត។',
                    'description' => 'បង្កើនភាពរឹងមាំជញ្ជាំងកោសិកា កាត់បន្ថយការជ្រុះផ្កានៅពេលអាកាសធាតុប្រែប្រួល។',
                    'usage_instructions' => 'លាយ ២០-៣០ ម.ល ក្នុងទឹក ២០ លីត្រ បាញ់រៀងរាល់ ១០-១៤ ថ្ងៃម្តង។',
                    'safety_precautions' => 'ក្រឡុកដបឱ្យសព្វមុនពេលលាយទឹក។',
                ],
                'en' => [
                    'name' => 'Bong Din Ca-Boron Blossom Guard',
                    'slug' => 'bong-din-ca-boron-blossom-guard',
                    'short_description' => 'Liquid Calcium-Boron-Zinc complex preventing flower abortion and fruit cracking.',
                    'description' => 'Enhances pollen tube viability, fruit set retention, and cell-wall firmness across orchards and fruiting vegetables.',
                    'usage_instructions' => 'Dilute 20–30 mL per 20L water and apply from flower bud emergence through early fruit set.',
                    'safety_precautions' => 'Shake well before use. Store between 5°C and 35°C.',
                ],
            ],
        ];

        $productMap = [];
        foreach ($productsData as $prodItem) {
            $product = Product::query()->updateOrCreate(
                ['sku' => $prodItem['sku']],
                [
                    'row_no' => $prodItem['row_no'],
                    'category_id' => $categoryMap[$prodItem['category']]->id,
                    'npk_formula' => $prodItem['npk_formula'],
                    'formulation_type' => $prodItem['formulation_type'],
                    'packaging_variants' => $prodItem['packaging_variants'],
                    'nutrients' => $prodItem['nutrients'],
                    'application_schedules' => $prodItem['application_schedules'],
                    'is_featured' => $prodItem['is_featured'],
                    'is_active' => true,
                    'published_at' => now()->subDays(10 - $prodItem['row_no']),
                ],
            );

            $cropIds = [];
            foreach ($prodItem['crops'] as $cropKey) {
                if (isset($cropMap[$cropKey])) {
                    $cropIds[] = $cropMap[$cropKey]->id;
                }
            }
            $product->crops()->sync($cropIds);

            foreach (['km', 'en'] as $loc) {
                $product->translations()->updateOrCreate(['locale' => $loc], $prodItem[$loc]);
            }
            $productMap[$prodItem['sku']] = $product;
        }

        // 4. Daily News & Agronomic Posts
        $postsData = [
            [
                'row_no' => 1,
                'category' => 'CAT-NPK',
                'post_type' => 'agronomy_tip',
                'is_featured' => true,
                'published_at' => now()->subDays(1),
                'km' => [
                    'title' => 'បច្ចេកទេសដាក់ជីស្រូវដំណាក់កាលបែកគុម្ព ឱ្យចេញផ្លែច្រើននៅរដូវវស្សា',
                    'slug' => 'wet-season-rice-tillering-fertilizer-guide-km',
                    'excerpt' => 'ការគ្រប់គ្រងកម្រិតទឹក និងពេលវេលាបាចជី 20-20-15+MgO គឺជាគន្លឹះបង្កើនដើមស្រូវមានផ្លែ។',
                    'content' => "នៅក្នុងរដូវវស្សា កសិករគួរបញ្ចេញទឹកឱ្យនៅសល់ត្រឹម ២ ទៅ ៣ សង់ទីម៉ែត្រមុនពេលបាចជីលើកទីពីរ (អាយុ ២៥-៣៥ ថ្ងៃ)។\n\nការប្រើប្រាស់ជី បងដី 20-20-15+MgO ជួយឱ្យដើមស្រូវបែកគុម្ពស្មើគ្នា ស្លឹកបៃតងក្រាស់ និងធន់នឹងជំងឺផ្សិត។",
                ],
                'en' => [
                    'title' => 'Optimal Wet-Season Rice Tillering Nutrition for Productive Panicles',
                    'slug' => 'wet-season-rice-tillering-fertilizer-guide',
                    'excerpt' => 'Managing shallow paddy water and timing NPK 20-20-15+MgO top-dressing cuts nutrient loss and boosts effective tillers.',
                    'content' => "During wet-season cultivation, lowering standing paddy water to 2–3 cm before applying your second top-dressing (25–35 DAT) dramatically reduces nitrogen runoff.\n\nApplying Bong Din Power-Yield 20-20-15+MgO promotes uniform productive tillers, thicker leaves, and stronger stems ahead of panicle initiation.",
                ],
            ],
            [
                'row_no' => 2,
                'category' => 'CAT-BIO',
                'post_type' => 'field_visit',
                'is_featured' => true,
                'published_at' => now()->subDays(3),
                'km' => [
                    'title' => 'សកម្មភាពចុះពិនិត្យដីដំឡូងមីជាមួយកសិករនៅខេត្តកំពង់ចាម',
                    'slug' => 'kampong-cham-cassava-soil-clinic-km',
                    'excerpt' => 'ក្រុមអ្នកជំនាញបងដី អាហ្គ្រោ បានវាស់កម្រិត pH ដី និងណែនាំការប្រើជីសរីរាង្គហ៊ុយមិក។',
                    'content' => "កាលពីសប្តាហ៍មុន ក្រុមបច្ចេកទេសយើងបានចុះជួបកសិករដាំដំឡូងមីជាង ៤៥ គ្រួសារនៅស្រុកត្បូងឃ្មុំ និងចំការលើ។\n\nលទ្ធផលតេស្តដីបង្ហាញថា ដីដាំដំឡូងមីជាច្រើនឆ្នាំមានកម្រិត pH ទាប ដែលតម្រូវឱ្យបន្ថែមជីជីវៈ-ហ៊ុយមិក ២៥០ គ.ក្រ/ហិកតា ដើម្បីឱ្យឫសមើមស្រូបជីបានពេញលេញ។",
                ],
                'en' => [
                    'title' => 'Field Soil Clinic with Cassava Growers in Kampong Cham',
                    'slug' => 'kampong-cham-cassava-soil-clinic',
                    'excerpt' => 'Our agronomy team tested topsoil pH across 45 farms and demonstrated Bio-Humic pellet incorporation.',
                    'content' => "Last week, Bong Din Agro agronomists partnered with 45 cassava smallholders to test soil pH and compaction levels.\n\nIncorporating 250 kg/ha of Bio-Humic Soil Conditioner restored root zone porosity and unlocked phosphorus availability on multi-year upland plots.",
                ],
            ],
            [
                'row_no' => 3,
                'category' => 'CAT-FOLIAR',
                'post_type' => 'news',
                'is_featured' => false,
                'published_at' => now()->subDays(5),
                'km' => [
                    'title' => 'បងដី អាហ្គ្រោ បើកដំណើរការឃ្លាំងចែកចាយប្រចាំភូមិភាគពាយ័ព្យនៅខេត្តបាត់ដំបង',
                    'slug' => 'battambang-regional-depot-launch-km',
                    'excerpt' => 'បង្កើនល្បឿនដឹកជញ្ជូនជីដល់ដៃតំណាងចែកចាយ និងកសិករនៅបាត់ដំបង បន្ទាយមានជ័យ និងពោធិ៍សាត់។',
                    'content' => 'ឃ្លាំងថ្មីទំហំ ៣,៥០០ ម៉ែត្រការ៉េ នៅខេត្តបាត់ដំបង ធានាបាននូវស្តុកជីគ្រប់គ្រាន់ និងគុណភាពគ្រាប់ជីល្អបំផុតក្នុងរដូវភ្ជួររាស់។',
                ],
                'en' => [
                    'title' => 'New Northwest Distribution Hub Opens in Battambang',
                    'slug' => 'battambang-regional-depot-launch',
                    'excerpt' => 'Faster same-day dispatch for authorized dealers across Battambang, Banteay Meanchey, and Pursat.',
                    'content' => 'Our new 3,500 sqm climate-managed depot in Battambang ensures year-round fertilizer availability and moisture-protected storage for northwest rice and maize producers.',
                ],
            ],
            [
                'row_no' => 4,
                'category' => 'CAT-MICRO',
                'post_type' => 'agronomy_tip',
                'is_featured' => false,
                'published_at' => now()->subDays(7),
                'km' => [
                    'title' => 'វិធីការពារជ្រុះផ្កាទុរេន និងស្វាយ ក្នុងអំឡុងពេលអាកាសធាតុប្រែប្រួល',
                    'slug' => 'preventing-durian-mango-blossom-drop-km',
                    'excerpt' => 'ការប្រើប្រាស់កាល់ស្យូម-បូរ៉ុន មុនផ្ការីក ជួយបង្កើនអត្រាជាប់ក្តិបផ្លែ។',
                    'content' => 'នៅពេលមានភ្លៀងកក់ខែ ឬក្តៅខ្លាំង ផ្កាទុរេន និងស្វាយងាយជ្រុះ។ សូមបាញ់បំប៉ន បងដី កាល់ស្យូម-បូរ៉ុន ២០ ម.ល/ទឹក ២០ លីត្រ ចំនួន ២ ដង មុនពេលផ្ការីកពេញ។',
                ],
                'en' => [
                    'title' => 'Preventing Durian & Mango Blossom Drop During Weather Swings',
                    'slug' => 'preventing-durian-mango-blossom-drop',
                    'excerpt' => 'Pre-bloom Calcium-Boron sprays strengthen flower pedicels and improve early fruit retention.',
                    'content' => 'Sudden unseasonal rain or heat spikes trigger ethylene stress and blossom drop. Two foliar applications of Bong Din Ca-Boron Blossom Guard prior to full bloom strengthen pollination and fruit set.',
                ],
            ],
        ];

        foreach ($postsData as $postItem) {
            $existing = Post::query()
                ->whereHas('translations', fn ($q) => $q->where('slug', $postItem['en']['slug']))
                ->first();

            if ($existing === null) {
                $post = Post::query()->create([
                    'row_no' => $postItem['row_no'],
                    'category_id' => $categoryMap[$postItem['category']]->id,
                    'author_id' => $author?->id,
                    'post_type' => $postItem['post_type'],
                    'status' => 'published',
                    'is_featured' => $postItem['is_featured'],
                    'published_at' => $postItem['published_at'],
                ]);
            } else {
                $post = $existing;
                $post->update([
                    'row_no' => $postItem['row_no'],
                    'category_id' => $categoryMap[$postItem['category']]->id,
                    'post_type' => $postItem['post_type'],
                    'status' => 'published',
                    'is_featured' => $postItem['is_featured'],
                    'published_at' => $postItem['published_at'],
                ]);
            }

            foreach (['km', 'en'] as $loc) {
                $post->translations()->updateOrCreate(['locale' => $loc], $postItem[$loc]);
            }
        }

        // 5. Case Studies
        $studiesData = [
            [
                'row_no' => 1,
                'crop' => 'rice',
                'product' => 'BDA-NPK-16168',
                'province' => 'Battambang',
                'yield_increase_percent' => 26.50,
                'trial_date' => now()->subDays(30)->toDateString(),
                'is_featured' => true,
                'km' => [
                    'title' => 'ការសាកល្បងស្រូវផ្ការំដួលលើផ្ទៃដី ៥ ហិកតា នៅស្រុកសង្កែ ខេត្តបាត់ដំបង',
                    'slug' => 'battambang-phka-rumduol-rice-trial-km',
                    'farmer_or_farm_name' => 'សហគមន៍កសិកម្មសង្កែរុងរឿង',
                    'summary' => 'ការប្រើប្រាស់ 16-16-8+TE រួមជាមួយ Bio-Humic ផ្តល់ទិន្នផល ៥.៣ តោន/ហិកតា ខ្ពស់ជាងដីប្រៀបធៀប ២៦.៥%។',
                    'challenge' => 'ដីស្រែមានសភាពរឹងណែន និងកង្វះជាតិស័ង្កសី ធ្វើឱ្យកូនស្រូវងាប់ច្រើនក្រោយសាបព្រួស។',
                    'solution' => 'ប្រើជីវៈ-ហ៊ុយមិក ២០០ គ.ក្រ/ហិកតា និង 16-16-8+TE ១៥០ គ.ក្រ/ហិកតា ដាក់ទ្រាប់បាត។',
                    'results' => 'ស្រូវបែកគុម្ពបានមធ្យម ១៨ ដើម/គុម្ព គ្រាប់ពេញល្អ ហើយទិន្នផលកើនពី ៤.១៩ តោន ដល់ ៥.៣០ តោន/ហិកតា។',
                ],
                'en' => [
                    'title' => '5-Hectare Phka Rumduol Rice Trial in Sangkae, Battambang',
                    'slug' => 'battambang-phka-rumduol-rice-trial',
                    'farmer_or_farm_name' => 'Sangkae Rung Roeung Agri Cooperative',
                    'summary' => 'Combined Pro-Grow 16-16-8+TE and Bio-Humic program achieved 5.30 t/ha vs 4.19 t/ha control (+26.5%).',
                    'challenge' => 'Compacted paddy clay with low zinc availability caused slow early seedling recovery.',
                    'solution' => 'Basal application of 200 kg/ha Bio-Humic + 150 kg/ha Bong Din Pro-Grow 16-16-8+TE.',
                    'results' => 'Averaged 18 productive tillers per hill with heavier panicles and +26.5% marketable grain yield.',
                ],
            ],
            [
                'row_no' => 2,
                'crop' => 'cassava',
                'product' => 'BDA-NPK-202015',
                'province' => 'Kampong Cham',
                'yield_increase_percent' => 31.20,
                'trial_date' => now()->subDays(45)->toDateString(),
                'is_featured' => true,
                'km' => [
                    'title' => 'លទ្ធផលដំឡូងមីលើដីក្រហមនៅស្រុកចំការលើ ខេត្តកំពង់ចាម',
                    'slug' => 'kampong-cham-cassava-yield-trial-km',
                    'farmer_or_farm_name' => 'ចម្ការលោក ហេង សុវណ្ណ',
                    'summary' => 'ទទួលបានទិន្នផលមើមស្រស់ ៣៦.២ តោន/ហិកតា ជាមួយកម្រិតម្សៅ ២៧%។',
                    'challenge' => 'ដីចម្ការដាំដុះជាប់ៗគ្នាច្រើនឆ្នាំ បាត់បង់ប៉ូតាស្យូម និងសារធាតុសរីរាង្គ។',
                    'solution' => 'អនុវត្តកម្មវិធី 20-20-15+MgO នៅអាយុ ១ ខែ និងបំប៉នប៉ូតាស្យូមនៅអាយុ ៣ ខែ។',
                    'results' => 'ទិន្នផលមើមស្រស់កើន ៣១.២% និងកម្រិតម្សៅកើនពី ២៣% ដល់ ២៧%។',
                ],
                'en' => [
                    'title' => 'High-Starch Cassava Demonstration in Chamkar Leu, Kampong Cham',
                    'slug' => 'kampong-cham-cassava-yield-trial',
                    'farmer_or_farm_name' => 'Mr. Heng Sovann Farm',
                    'summary' => 'Achieved 36.2 t/ha fresh root yield with 27% starch content (+31.2% over farmer standard).',
                    'challenge' => 'Continuous monocropping depleted potassium and organic matter on red basalt soil.',
                    'solution' => 'Side-dressed 20-20-15+MgO at 30 days followed by potash finisher at 90 days.',
                    'results' => 'Fresh root tonnage climbed 31.2% and factory starch test increased from 23% to 27%.',
                ],
            ],
            [
                'row_no' => 3,
                'crop' => 'orchard',
                'product' => 'BDA-WSF-12636',
                'province' => 'Takeo',
                'yield_increase_percent' => 24.00,
                'trial_date' => now()->subDays(20)->toDateString(),
                'is_featured' => true,
                'km' => [
                    'title' => 'ការកែលម្អគុណភាពផ្លែស្វាយកែវរមៀតនៅស្រុកត្រាំកក់ ខេត្តតាកែវ',
                    'slug' => 'takeo-mango-orchard-fertigation-trial-km',
                    'farmer_or_farm_name' => 'ចម្ការស្វាយមិត្តភាពត្រាំកក់',
                    'summary' => 'បង្កើនអត្រាផ្លែលេខ ១ នាំចេញបានដល់ ៨៨% ជាមួយ 12-6-36+TE។',
                    'challenge' => 'ផ្លែស្វាយតូច និងជ្រុះច្រើនមុនពេលប្រមូលផល។',
                    'solution' => 'បាញ់ Ca-Boron ពេលចេញផ្កា និងស្រោច 12-6-36+TE តាមប្រព័ន្ធទឹក។',
                    'results' => 'ទម្ងន់ផ្លែមធ្យមកើន ២៤% និងសំបកស្អាតគ្មានស្នាមប្រេះ។',
                ],
                'en' => [
                    'title' => 'Export-Grade Keo Romeat Mango Trial in Tram Kak, Takeo',
                    'slug' => 'takeo-mango-orchard-fertigation-trial',
                    'farmer_or_farm_name' => 'Tram Kak Friendship Mango Orchard',
                    'summary' => 'Increased Grade-A export pack-out rate to 88% using Sweet-Fruit 12-6-36+TE.',
                    'challenge' => 'Undersized fruit and pre-harvest drop caused significant export rejections.',
                    'solution' => 'Combined Ca-Boron Blossom Guard at flowering with weekly 12-6-36+TE fertigation.',
                    'results' => 'Average fruit weight rose 24% with uniform golden skin finish and Brix 17.5°.',
                ],
            ],
        ];

        foreach ($studiesData as $studyItem) {
            $existing = CaseStudy::query()
                ->whereHas('translations', fn ($q) => $q->where('slug', $studyItem['en']['slug']))
                ->first();

            if ($existing === null) {
                $study = CaseStudy::query()->create([
                    'row_no' => $studyItem['row_no'],
                    'crop_id' => $cropMap[$studyItem['crop']]->id,
                    'product_id' => $productMap[$studyItem['product']]->id,
                    'province' => $studyItem['province'],
                    'yield_increase_percent' => $studyItem['yield_increase_percent'],
                    'trial_date' => $studyItem['trial_date'],
                    'is_featured' => $studyItem['is_featured'],
                    'is_active' => true,
                ]);
            } else {
                $study = $existing;
                $study->update([
                    'row_no' => $studyItem['row_no'],
                    'crop_id' => $cropMap[$studyItem['crop']]->id,
                    'product_id' => $productMap[$studyItem['product']]->id,
                    'province' => $studyItem['province'],
                    'yield_increase_percent' => $studyItem['yield_increase_percent'],
                    'trial_date' => $studyItem['trial_date'],
                    'is_featured' => $studyItem['is_featured'],
                    'is_active' => true,
                ]);
            }

            foreach (['km', 'en'] as $loc) {
                $study->translations()->updateOrCreate(['locale' => $loc], $studyItem[$loc]);
            }
        }

        // 6. Dealers
        $dealersData = [
            [
                'row_no' => 1,
                'province' => 'Phnom Penh',
                'district' => 'Meanchey',
                'phone' => '+855 23 900 111',
                'telegram' => '@bongdinagro_hq',
                'email' => 'hq@bongdinagro.com',
                'latitude' => 11.5256000,
                'longitude' => 104.9182000,
                'map_url' => 'https://maps.google.com/?q=11.5256,104.9182',
                'is_featured' => true,
                'km' => [
                    'name' => 'ការិយាល័យកណ្តាល និងឃ្លាំងភ្នំពេញ (បងដី អាហ្គ្រោ)',
                    'slug' => 'phnom-penh-hq-depot-km',
                    'address' => 'ផ្លូវជាតិលេខ២ សង្កាត់ចាក់អង្រែក្រោម ខណ្ឌមានជ័យ រាជធានីភ្នំពេញ',
                    'working_hours' => 'ច័ន្ទ - សៅរ៍: ០៧:៣០ - ១៧:៣០',
                    'notes' => 'ផ្តល់សេវាបោះដុំទូទាំងប្រទេស និងប្រឹក្សាកសិកម្ម។',
                ],
                'en' => [
                    'name' => 'Bong Din Agro HQ & Central Depot',
                    'slug' => 'phnom-penh-hq-depot',
                    'address' => 'National Road 2, Chak Angre Kraom, Meanchey, Phnom Penh',
                    'working_hours' => 'Mon - Sat: 07:30 - 17:30',
                    'notes' => 'National wholesale distribution and agronomy laboratory center.',
                ],
            ],
            [
                'row_no' => 2,
                'province' => 'Battambang',
                'district' => 'Sangkae',
                'phone' => '+855 12 455 789',
                'telegram' => '@bongdin_battambang',
                'email' => 'battambang@bongdinagro.com',
                'latitude' => 13.0957000,
                'longitude' => 103.2022000,
                'map_url' => 'https://maps.google.com/?q=13.0957,103.2022',
                'is_featured' => true,
                'km' => [
                    'name' => 'ដេប៉ូចែកចាយបាត់ដំបង រុងរឿង',
                    'slug' => 'battambang-rung-roeung-depot-km',
                    'address' => 'ផ្លូវជាតិលេខ៥ ភូមិអូរតាគី ស្រុកសង្កែ ខេត្តបាត់ដំបង',
                    'working_hours' => 'រៀងរាល់ថ្ងៃ: ០៧:០០ - ១៨:០០',
                    'notes' => 'មានស្តុកជីស្រូវ និងពោតគ្រប់ប្រភេទ។',
                ],
                'en' => [
                    'name' => 'Battambang Rung Roeung Agri Depot',
                    'slug' => 'battambang-rung-roeung-depot',
                    'address' => 'National Road 5, O Ta Ki, Sangkae, Battambang',
                    'working_hours' => 'Daily: 07:00 - 18:00',
                    'notes' => 'Full stock of paddy rice and maize compound fertilizers.',
                ],
            ],
            [
                'row_no' => 3,
                'province' => 'Kampong Cham',
                'district' => 'Chamkar Leu',
                'phone' => '+855 92 678 321',
                'telegram' => '@bongdin_kgcham',
                'email' => 'kampongcham@bongdinagro.com',
                'latitude' => 12.1892000,
                'longitude' => 105.2881000,
                'map_url' => 'https://maps.google.com/?q=12.1892,105.2881',
                'is_featured' => true,
                'km' => [
                    'name' => 'តំណាងចែកចាយដីក្រហម កំពង់ចាម',
                    'slug' => 'kampong-cham-redsoil-dealer-km',
                    'address' => 'ផ្សារថ្នល់ទទឹង ស្រុកចំការលើ ខេត្តកំពង់ចាម',
                    'working_hours' => 'រៀងរាល់ថ្ងៃ: ០៧:០០ - ១៧:៣០',
                    'notes' => 'ជំនាញផ្នែកដំណាំដំឡូងមី កៅស៊ូ និងចម្ការទុរេន។',
                ],
                'en' => [
                    'name' => 'Kampong Cham Red-Soil Agri Center',
                    'slug' => 'kampong-cham-redsoil-dealer',
                    'address' => 'Thnal Totueng Market, Chamkar Leu, Kampong Cham',
                    'working_hours' => 'Daily: 07:00 - 17:30',
                    'notes' => 'Specialized stock for cassava, rubber, and durian estates.',
                ],
            ],
            [
                'row_no' => 4,
                'province' => 'Takeo',
                'district' => 'Tram Kak',
                'phone' => '+855 89 344 510',
                'telegram' => '@bongdin_takeo',
                'email' => 'takeo@bongdinagro.com',
                'latitude' => 10.9908000,
                'longitude' => 104.6791000,
                'map_url' => 'https://maps.google.com/?q=10.9908,104.6791',
                'is_featured' => false,
                'km' => [
                    'name' => 'ហាងកសិកម្មមិត្តភាព តាកែវ',
                    'slug' => 'takeo-friendship-agri-km',
                    'address' => 'ផ្លូវជាតិលេខ៣ ផ្សារអង្គតាសោម ស្រុកត្រាំកក់ ខេត្តតាកែវ',
                    'working_hours' => 'រៀងរាល់ថ្ងៃ: ០៧:០០ - ១៧:០០',
                    'notes' => 'មានសេវាដឹកជញ្ជូនដល់ចម្ការ និងស្រែ។',
                ],
                'en' => [
                    'name' => 'Takeo Friendship Agro Supply',
                    'slug' => 'takeo-friendship-agro-supply',
                    'address' => 'National Road 3, Angk Ta Saom, Tram Kak, Takeo',
                    'working_hours' => 'Daily: 07:00 - 17:00',
                    'notes' => 'Direct farm delivery available across Takeo province.',
                ],
            ],
        ];

        foreach ($dealersData as $dealerItem) {
            $existing = Dealer::query()
                ->whereHas('translations', fn ($q) => $q->where('slug', $dealerItem['en']['slug']))
                ->first();

            if ($existing === null) {
                $dealer = Dealer::query()->create([
                    'row_no' => $dealerItem['row_no'],
                    'province' => $dealerItem['province'],
                    'district' => $dealerItem['district'],
                    'phone' => $dealerItem['phone'],
                    'telegram' => $dealerItem['telegram'],
                    'email' => $dealerItem['email'],
                    'latitude' => $dealerItem['latitude'],
                    'longitude' => $dealerItem['longitude'],
                    'map_url' => $dealerItem['map_url'],
                    'is_featured' => $dealerItem['is_featured'],
                    'is_active' => true,
                ]);
            } else {
                $dealer = $existing;
                $dealer->update([
                    'row_no' => $dealerItem['row_no'],
                    'province' => $dealerItem['province'],
                    'district' => $dealerItem['district'],
                    'phone' => $dealerItem['phone'],
                    'telegram' => $dealerItem['telegram'],
                    'email' => $dealerItem['email'],
                    'latitude' => $dealerItem['latitude'],
                    'longitude' => $dealerItem['longitude'],
                    'map_url' => $dealerItem['map_url'],
                    'is_featured' => $dealerItem['is_featured'],
                    'is_active' => true,
                ]);
            }

            foreach (['km', 'en'] as $loc) {
                $dealer->translations()->updateOrCreate(['locale' => $loc], $dealerItem[$loc]);
            }
        }

        // 7. Sample Inquiries
        if (Inquiry::withTrashed()->count() === 0) {
            Inquiry::query()->create([
                'row_no' => 1,
                'product_id' => $productMap['BDA-NPK-16168']->id,
                'inquiry_type' => 'quotation',
                'full_name' => 'Pheap Vannak',
                'phone' => '+855 12 345 678',
                'email' => 'vannak.farm@example.com',
                'company_or_farm' => 'Prey Veng Rice Co-op',
                'province' => 'Prey Veng',
                'subject' => 'Wholesale quotation for 10 tons of NPK 16-16-8+TE',
                'message' => 'We are preparing for wet-season rice planting across 45 hectares and would like wholesale pricing with delivery to Peam Ro.',
                'status' => 'new',
                'locale' => 'en',
            ]);

            Inquiry::query()->create([
                'row_no' => 2,
                'product_id' => $productMap['BDA-BIO-HUMIC']->id,
                'inquiry_type' => 'agronomy',
                'full_name' => 'សុខ ចាន់ណា',
                'phone' => '+855 96 555 4321',
                'province' => 'Kampong Speu',
                'subject' => 'សាកសួរអំពីការប្រើជីហ៊ុយមិកលើដីចម្ការស្វាយ',
                'message' => 'ចម្ការស្វាយខ្ញុំមានទំហំ ៨ ហិកតា ដីរាងរឹង តើគួរដាក់បរិមាណប៉ុន្មានគីឡូក្នុងមួយដើម?',
                'status' => 'in_progress',
                'locale' => 'km',
            ]);
        }
    }
}
