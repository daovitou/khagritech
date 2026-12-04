<?php

namespace Database\Seeders;

use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        if (SocialLink::withTrashed()->exists()) {
            return;
        }

        $links = [
            [
                'row_no' => 1,
                'platform' => 'facebook',
                'label' => 'Facebook',
                'label_km' => 'ហ្វេសប៊ុក',
                'url' => 'https://facebook.com/bongdinagro',
                'handle' => '@bongdinagro',
            ],
            [
                'row_no' => 2,
                'platform' => 'telegram',
                'label' => 'Telegram Channel',
                'label_km' => 'ឆានែលតេឡេក្រាម',
                'url' => 'https://t.me/bongdinagro',
                'handle' => '@bongdinagro',
            ],
            [
                'row_no' => 3,
                'platform' => 'youtube',
                'label' => 'YouTube',
                'label_km' => 'យូធូប',
                'url' => 'https://youtube.com/@bongdinagro',
                'handle' => '@bongdinagro',
            ],
            [
                'row_no' => 4,
                'platform' => 'tiktok',
                'label' => 'TikTok',
                'label_km' => 'តិកតុក',
                'url' => 'https://tiktok.com/@bongdinagro',
                'handle' => '@bongdinagro',
            ],
        ];

        foreach ($links as $data) {
            SocialLink::query()->create([
                ...$data,
                'is_active' => true,
            ]);
        }
    }
}
