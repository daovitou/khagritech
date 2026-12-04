<?php

namespace Database\Seeders;

use App\Models\Sponsor;
use Illuminate\Database\Seeder;

class SponsorSeeder extends Seeder
{
    public function run(): void
    {
        if (Sponsor::withTrashed()->exists()) {
            return;
        }

        $sponsors = [
            ['row_no' => 1, 'name' => 'Mekong Rice Cooperative', 'name_km' => 'សហគមន៍ស្រូវមេគង្គ', 'website_url' => 'https://bongdinagro.com'],
            ['row_no' => 2, 'name' => 'Battambang Agro Hub', 'name_km' => 'មជ្ឈមណ្ឌលកសិកម្មបាត់ដំបង', 'website_url' => 'https://bongdinagro.com'],
            ['row_no' => 3, 'name' => 'Tonle Sap Bio-Labs', 'name_km' => 'មន្ទីរពិសោធន៍ជីវសាស្ត្រទន្លេសាប', 'website_url' => 'https://bongdinagro.com'],
            ['row_no' => 4, 'name' => 'Kampong Cham Growers', 'name_km' => 'សមាគមដាំដុះកំពង់ចាម', 'website_url' => 'https://bongdinagro.com'],
            ['row_no' => 5, 'name' => 'GreenDelta Organics', 'name_km' => 'ហ្គ្រីនដែលតា អរហ្គានិក', 'website_url' => 'https://bongdinagro.com'],
            ['row_no' => 6, 'name' => 'Phnom Penh AgriTrade', 'name_km' => 'ភ្នំពេញ អាហ្គ្រីត្រេដ', 'website_url' => 'https://bongdinagro.com'],
            ['row_no' => 7, 'name' => 'Prey Veng Seed & Soil', 'name_km' => 'ពូជ និងដីព្រៃវែង', 'website_url' => 'https://bongdinagro.com'],
            ['row_no' => 8, 'name' => 'Takeo Harvest Alliance', 'name_km' => 'សម្ព័ន្ធប្រមូលផលតាកែវ', 'website_url' => 'https://bongdinagro.com'],
        ];

        foreach ($sponsors as $data) {
            Sponsor::query()->create([
                ...$data,
                'is_active' => true,
            ]);
        }
    }
}
