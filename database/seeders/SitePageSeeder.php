<?php

namespace Database\Seeders;

use App\Models\SitePage;
use App\Models\SitePageTranslation;
use Illuminate\Database\Seeder;

class SitePageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'row_no' => 1,
                'page_key' => 'about',
                'is_system' => true,
                'is_active' => true,
                'extra_data' => [
                    'badge_en' => 'About Bong Din Agro',
                    'badge_km' => 'អំពី បង ឌីន អាហ្គ្រោ',
                ],
                'translations' => [
                    'en' => [
                        'title' => 'Science-Led Crop Nutrition for Cambodia’s Farmers',
                        'slug' => 'about-bong-din-agro',
                        'subtitle' => 'We formulate, import, and distribute high-efficiency granular NPK fertilizers, bio-organic soil conditioners, and chelated micronutrients engineered for Southeast Asian soils.',
                        'content' => 'Bong Din Agro partners with agronomists, agricultural cooperatives, and provincial dealers across all 25 provinces of Cambodia to deliver balanced crop nutrition that improves yields while protecting long-term soil fertility.',
                        'sections' => [
                            [
                                'title' => 'Our Mission',
                                'body' => 'To empower Cambodian farmers with reliable, science-backed crop nutrition programs and practical agronomic guidance that boost harvest profitability and protect soil health.',
                            ],
                            [
                                'title' => 'Quality & Compliance',
                                'body' => 'Every fertilizer batch undergoes strict laboratory nutrient verification, moisture control, and regulatory registration with the Ministry of Agriculture, Forestry and Fisheries (MAFF).',
                            ],
                            [
                                'title' => 'Provincial Warehouse Network',
                                'body' => 'Strategic storage hubs in Phnom Penh, Battambang, Kampong Cham, and Takeo ensure timely seasonal delivery to authorized dealers and commercial farms.',
                            ],
                            [
                                'title' => 'Field Agronomist Support',
                                'body' => 'Our field agronomy team conducts soil pH diagnostics, crop-stage demonstrations, and farmer workshops across rice, cassava, fruit orchard, and vegetable zones.',
                            ],
                        ],
                        'meta_title' => 'About Us | Bong Din Agro',
                        'meta_description' => 'Learn about Bong Din Agro, our crop nutrition mission, quality assurance, and nationwide dealer network in Cambodia.',
                    ],
                    'km' => [
                        'title' => 'អាហារូបត្ថម្ភដំណាំផ្អែកលើវិទ្យាសាស្ត្រសម្រាប់កសិករកម្ពុជា',
                        'slug' => 'about-bong-din-agro-km',
                        'subtitle' => 'យើងផ្គត់ផ្គង់ និងចែកចាយជី NPK គ្រាប់ប្រសិទ្ធភាពខ្ពស់ ជីសរីរាង្គកែលម្អដី និងមីក្រូសារធាតុចិញ្ចឹមដែលសមស្របនឹងប្រភេទដីនៅតំបន់អាស៊ីអាគ្នេយ៍។',
                        'content' => 'បង ឌីន អាហ្គ្រោ សហការជាមួយអ្នកជំនាញកសិកម្ម សហគមន៍កសិកម្ម និងតំណាងចែកចាយទូទាំង ២៥ រាជធានី-ខេត្ត ដើម្បីផ្តល់ដំណោះស្រាយជីវសាស្ត្រ និងគីមីប្រកបដោយតុល្យភាព សំដៅបង្កើនទិន្នផល និងរក្សាជីជាតិដីរយៈពេលវែង។',
                        'sections' => [
                            [
                                'title' => 'បេសកកម្មរបស់យើង',
                                'body' => 'ផ្តល់ជូនកសិករកម្ពុជានូវកម្មវិធីអាហារូបត្ថម្ភដំណាំប្រកបដោយគុណភាព និងការប្រឹក្សាបច្ចេកទេសជាក់ស្តែង ដើម្បីបង្កើនប្រាក់ចំណូល និងថែរក្សាសុខភាពដី។',
                            ],
                            [
                                'title' => 'គុណភាព និងស្តង់ដារបច្ចេកទេស',
                                'body' => 'ជីគ្រប់ឡូតិ៍ត្រូវបានត្រួតពិនិត្យសមាសធាតុសារធាតុចិញ្ចឹម និងសំណើមយ៉ាងតឹងរ៉ឹងនៅមន្ទីរពិសោធន៍ ព្រមទាំងចុះបញ្ជីត្រឹមត្រូវតាមបទប្បញ្ញត្តិរបស់ក្រសួងកសិកម្ម រុក្ខាប្រមាញ់ និងនេសាទ។',
                            ],
                            [
                                'title' => 'បណ្តាញឃ្លាំងស្តុកតាមតំបន់',
                                'body' => 'មជ្ឈមណ្ឌលស្តុកទំនិញនៅភ្នំពេញ បាត់ដំបង កំពង់ចាម និងតាកែវ ធានាការដឹកជញ្ជូនទាន់ពេលវេលាសម្រាប់រដូវកាលដាំដុះ។',
                            ],
                            [
                                'title' => 'ការគាំទ្រពីអ្នកជំនាញកសិកម្ម',
                                'body' => 'ក្រុមការងារបច្ចេកទេសរបស់យើងចុះពិនិត្យកម្រិត pH ដី ធ្វើបង្ហាញកសិដ្ឋានគំរូ និងបណ្តុះបណ្តាលកសិករលើដំណាំស្រូវ ដំឡូងមី ឈើហូបផ្លែ និងបន្លែ។',
                            ],
                        ],
                        'meta_title' => 'អំពីយើង | បង ឌីន អាហ្គ្រោ',
                        'meta_description' => 'ស្វែងយល់អំពី បង ឌីន អាហ្គ្រោ បេសកកម្ម ការធានាគុណភាព និងបណ្តាញតំណាងចែកចាយទូទាំងប្រទេសកម្ពុជា។',
                    ],
                ],
            ],
            [
                'row_no' => 2,
                'page_key' => 'privacy',
                'is_system' => true,
                'is_active' => true,
                'extra_data' => [
                    'badge_en' => 'Legal & Compliance',
                    'badge_km' => 'ច្បាប់ និងអនុលោមភាព',
                ],
                'translations' => [
                    'en' => [
                        'title' => 'Privacy Policy',
                        'slug' => 'privacy-policy',
                        'subtitle' => 'How Bong Din Agro collects, uses, and protects your personal and business inquiry information.',
                        'content' => 'We respect your privacy and only collect information necessary to respond to agronomic consultations, dealer partnership applications, and product inquiries.',
                        'sections' => [
                            [
                                'title' => '1. Information We Collect',
                                'body' => 'When you submit an inquiry or dealer application, we collect your name, phone number, email address, farm or company name, province, and message details.',
                            ],
                            [
                                'title' => '2. How We Use Your Data',
                                'body' => 'Your contact information is used strictly by our agronomic support and sales teams to answer your questions, recommend crop nutrition programs, and coordinate dealer services.',
                            ],
                            [
                                'title' => '3. Data Protection & Retention',
                                'body' => 'We implement role-based access controls, encrypted transport, and audit logging. We never sell or rent your personal contact information to third parties.',
                            ],
                        ],
                        'meta_title' => 'Privacy Policy | Bong Din Agro',
                        'meta_description' => 'Privacy Policy for Bong Din Agro website, customer inquiries, and dealer applications.',
                    ],
                    'km' => [
                        'title' => 'គោលការណ៍ឯកជនភាព',
                        'slug' => 'privacy-policy-km',
                        'subtitle' => 'របៀបដែល បង ឌីន អាហ្គ្រោ ប្រមូល ប្រើប្រាស់ និងការពារព័ត៌មានផ្ទាល់ខ្លួន និងព័ត៌មានទំនាក់ទំនងរបស់លោកអ្នក។',
                        'content' => 'យើងគោរពឯកជនភាពរបស់លោកអ្នក និងប្រមូលតែព័ត៌មានចាំបាច់សម្រាប់ឆ្លើយតបការប្រឹក្សាកសិកម្ម សំណើធ្វើជាតំណាងចែកចាយ និងសំណួរអំពីផលិតផលប៉ុណ្ណោះ។',
                        'sections' => [
                            [
                                'title' => '១. ព័ត៌មានដែលយើងប្រមូល',
                                'body' => 'នៅពេលលោកអ្នកផ្ញើសំណួរ ឬដាក់ពាក្យធ្វើជាតំណាងចែកចាយ យើងប្រមូលឈ្មោះ លេខទូរស័ព្ទ អ៊ីមែល ឈ្មោះកសិដ្ឋាន ឬក្រុមហ៊ុន ខេត្ត និងខ្លឹមសារសាររបស់លោកអ្នក។',
                            ],
                            [
                                'title' => '២. ការប្រើប្រាស់ទិន្នន័យ',
                                'body' => 'ព័ត៌មានទំនាក់ទំនងត្រូវបានប្រើប្រាស់ដោយក្រុមអ្នកជំនាញកសិកម្ម និងផ្នែកលក់របស់យើង ដើម្បីផ្តល់ការប្រឹក្សាជី និងសម្របសម្រួលសេវាកម្មតំណាងចែកចាយ។',
                            ],
                            [
                                'title' => '៣. ការការពារ និងរក្សាទុកទិន្នន័យ',
                                'body' => 'យើងអនុវត្តការគ្រប់គ្រងសិទ្ធិចូលប្រើប្រាស់ប្រព័ន្ធ និងការការពារទិន្នន័យយ៉ាងតឹងរ៉ឹង។ យើងមិនលក់ ឬជួលព័ត៌មានផ្ទាល់ខ្លួនរបស់លោកអ្នកទៅភាគីទីបីឡើយ។',
                            ],
                        ],
                        'meta_title' => 'គោលការណ៍ឯកជនភាព | បង ឌីន អាហ្គ្រោ',
                        'meta_description' => 'គោលការណ៍ឯកជនភាពរបស់គេហទំព័រ បង ឌីន អាហ្គ្រោ។',
                    ],
                ],
            ],
            [
                'row_no' => 3,
                'page_key' => 'terms',
                'is_system' => true,
                'is_active' => true,
                'extra_data' => [
                    'badge_en' => 'Legal & Usage',
                    'badge_km' => 'លក្ខខណ្ឌប្រើប្រាស់',
                ],
                'translations' => [
                    'en' => [
                        'title' => 'Terms of Use',
                        'slug' => 'terms-of-use',
                        'subtitle' => 'Guidelines for using the Bong Din Agro website, product specifications, and agronomic schedules.',
                        'content' => 'By accessing this website, you agree to use our product guides and agronomic recommendations responsibly and in accordance with local agricultural regulations.',
                        'sections' => [
                            [
                                'title' => '1. Agronomic Guidance',
                                'body' => 'Application rates and nutrient schedules published on this site are general guidelines. Actual rates should be adjusted based on soil testing, crop variety, and seasonal rainfall.',
                            ],
                            [
                                'title' => '2. Intellectual Property',
                                'body' => 'All product names, technical documentation, field trial reports, and brand assets on this website belong to Bong Din Agro Co., Ltd.',
                            ],
                            [
                                'title' => '3. Authorized Dealers',
                                'body' => 'Purchases should be made through authorized dealers listed in our directory to guarantee genuine sealed packaging and technical warranty.',
                            ],
                        ],
                        'meta_title' => 'Terms of Use | Bong Din Agro',
                        'meta_description' => 'Terms of Use for Bong Din Agro website and agricultural technical guides.',
                    ],
                    'km' => [
                        'title' => 'លក្ខខណ្ឌនៃការប្រើប្រាស់',
                        'slug' => 'terms-of-use-km',
                        'subtitle' => 'គោលការណ៍ណែនាំសម្រាប់ការប្រើប្រាស់គេហទំព័រ បង ឌីន អាហ្គ្រោ និងឯកសារបច្ចេកទេសជី។',
                        'content' => 'តាមរយៈការចូលប្រើប្រាស់គេហទំព័រនេះ លោកអ្នកយល់ព្រមប្រើប្រាស់ឯកសារណែនាំផលិតផល និងបច្ចេកទេសដាំដុះដោយការទទួលខុសត្រូវ។',
                        'sections' => [
                            [
                                'title' => '១. ការណែនាំផ្នែកកសិកម្ម',
                                'body' => 'កម្រិតប្រើប្រាស់ជីដែលបានបង្ហាញលើគេហទំព័រគឺជាការណែនាំទូទៅ។ កម្រិតជាក់ស្តែងគួរកែសម្រួលតាមការវិភាគដី ពូជដំណាំ និងលក្ខខណ្ឌអាកាសធាតុ។',
                            ],
                            [
                                'title' => '២. កម្មសិទ្ធិបញ្ញា',
                                'body' => 'ឈ្មោះផលិតផល ឯកសារបច្ចេកទេស របាយការណ៍ពិសោធន៍ និងស្លាកសញ្ញាទាំងអស់នៅលើគេហទំព័រនេះជាកម្មសិទ្ធិរបស់ក្រុមហ៊ុន បង ឌីន អាហ្គ្រោ។',
                            ],
                            [
                                'title' => '៣. តំណាងចែកចាយផ្លូវការ',
                                'body' => 'សូមទិញផលិតផលពីតំណាងចែកចាយផ្លូវការដែលមានក្នុងបញ្ជីរបស់យើង ដើម្បីធានាបាននូវផលិតផលសុទ្ធ និងការគាំទ្របច្ចេកទេសត្រឹមត្រូវ។',
                            ],
                        ],
                        'meta_title' => 'លក្ខខណ្ឌប្រើប្រាស់ | បង ឌីន អាហ្គ្រោ',
                        'meta_description' => 'លក្ខខណ្ឌនៃការប្រើប្រាស់គេហទំព័រ បង ឌីន អាហ្គ្រោ។',
                    ],
                ],
            ],
            [
                'row_no' => 4,
                'page_key' => 'contact-info',
                'is_system' => true,
                'is_active' => true,
                'extra_data' => [
                    'phone' => '+855 23 888 999',
                    'email' => 'info@bongdinagro.com',
                    'telegram' => '@bongdinagro',
                    'hours_en' => 'Mon - Sat, 7:30 AM - 5:30 PM',
                    'hours_km' => 'ច័ន្ទ - សៅរ៍, ៧:៣០ ព្រឹក - ៥:៣០ ល្ងាច',
                ],
                'translations' => [
                    'en' => [
                        'title' => 'Head Office & Agronomic Support',
                        'slug' => 'contact-info',
                        'subtitle' => 'Reach our Phnom Penh headquarters or regional agronomy desks.',
                        'content' => 'Building 168, Russian Federation Blvd, Khan Sen Sok, Phnom Penh, Cambodia.',
                        'sections' => [],
                        'meta_title' => 'Contact Information | Bong Din Agro',
                        'meta_description' => 'Official phone, email, and head office address for Bong Din Agro.',
                    ],
                    'km' => [
                        'title' => 'ការិយាល័យកណ្តាល និងផ្នែកប្រឹក្សាកសិកម្ម',
                        'slug' => 'contact-info-km',
                        'subtitle' => 'ទំនាក់ទំនងការិយាល័យកណ្តាលនៅភ្នំពេញ ឬក្រុមការងារបច្ចេកទេសតាមតំបន់។',
                        'content' => 'អគារលេខ ១៦៨ មហាវិថីសហព័ន្ធរុស្ស៊ី ខណ្ឌសែនសុខ រាជធានីភ្នំពេញ ប្រទេសកម្ពុជា។',
                        'sections' => [],
                        'meta_title' => 'ព័ត៌មានទំនាក់ទំនង | បង ឌីន អាហ្គ្រោ',
                        'meta_description' => 'លេខទូរស័ព្ទ អ៊ីមែល និងអាសយដ្ឋានផ្លូវការរបស់ បង ឌីន អាហ្គ្រោ។',
                    ],
                ],
            ],
        ];

        foreach ($pages as $data) {
            $page = SitePage::withTrashed()->updateOrCreate(
                ['page_key' => $data['page_key']],
                [
                    'row_no' => $data['row_no'],
                    'is_system' => $data['is_system'],
                    'is_active' => $data['is_active'],
                    'extra_data' => $data['extra_data'],
                    'deleted_at' => null,
                ],
            );

            foreach ($data['translations'] as $locale => $fields) {
                SitePageTranslation::query()->updateOrCreate(
                    [
                        'site_page_id' => $page->id,
                        'locale' => $locale,
                    ],
                    $fields,
                );
            }
        }
    }
}
