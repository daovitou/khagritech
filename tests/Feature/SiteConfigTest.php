<?php

use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Sanctum\Sanctum;

beforeEach(function (): void {
    $this->seed(RbacSeeder::class);
});

it('allows authorized admin to view, update, and reset site config and shares it with public inertia pages', function (): void {
    $superAdmin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();

    $this->actingAs($superAdmin)
        ->get('/admin/site-config')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/SiteConfig/Index')
            ->where('config.site_name_en', 'Bong Din Agro')
            ->has('config.menu_items'));

    $payload = SiteSetting::defaultSiteConfig();
    $payload['site_name_en'] = 'Bong Din Agro Updated';
    $payload['site_name_km'] = 'បងដី អាហ្គ្រោ ថ្មី';
    $payload['contact_phone'] = '+855 12 345 678';
    $payload['contact_email'] = 'hello@bongdinagro.com';
    $payload['meta_title_en'] = 'Bong Din Agro | Best Crop Nutrition';
    $payload['robots_index'] = false;
    $payload['menu_items'][] = [
        'key' => 'promo',
        'label_en' => 'Promotions',
        'label_km' => 'ប្រូម៉ូសិន',
        'href' => '/products?featured=1',
        'visible' => true,
    ];

    $this->actingAs($superAdmin)
        ->put('/admin/site-config', $payload)
        ->assertRedirect();

    $this->get('/en')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('siteConfig.site_name_en', 'Bong Din Agro Updated')
            ->where('siteConfig.contact_phone', '+855 12 345 678')
            ->where('siteConfig.contact_email', 'hello@bongdinagro.com')
            ->where('siteConfig.meta_title_en', 'Bong Din Agro | Best Crop Nutrition')
            ->where('siteConfig.robots_index', false)
            ->has('siteConfig.menu_items', count(SiteSetting::defaultSiteConfig()['menu_items']) + 1));

    $this->actingAs($superAdmin)
        ->post('/admin/site-config/reset')
        ->assertRedirect();

    expect(SiteSetting::siteConfig()['site_name_en'])->toBe('Bong Din Agro');
});

it('forbids unauthorized users from accessing admin site config', function (): void {
    $viewer = User::factory()->create();

    $this->actingAs($viewer)
        ->get('/admin/site-config')
        ->assertForbidden();

    $this->actingAs($viewer)
        ->put('/admin/site-config', SiteSetting::defaultSiteConfig())
        ->assertForbidden();
});

it('exposes public and manage site-config API endpoints', function (): void {
    $this->getJson('/api/v1/site-config')
        ->assertOk()
        ->assertJsonPath('message', 'OK')
        ->assertJsonPath('data.site_name_en', 'Bong Din Agro');

    $viewer = User::factory()->create();
    Sanctum::actingAs($viewer);

    $this->getJson('/api/v1/manage/site-config')
        ->assertForbidden();

    $superAdmin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();
    Sanctum::actingAs($superAdmin, ['*']);

    $payload = SiteSetting::defaultSiteConfig();
    $payload['footer_copyright_en'] = '© 2026 Bong Din Agro Co., Ltd.';

    $this->putJson('/api/v1/manage/site-config', $payload)
        ->assertOk()
        ->assertJsonPath('data.footer_copyright_en', '© 2026 Bong Din Agro Co., Ltd.');

    $this->getJson('/api/v1/site-config')
        ->assertOk()
        ->assertJsonPath('data.footer_copyright_en', '© 2026 Bong Din Agro Co., Ltd.');
});
