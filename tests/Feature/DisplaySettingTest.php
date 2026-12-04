<?php

use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\HeroSlideSeeder;
use Database\Seeders\RbacSeeder;
use Database\Seeders\SponsorSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    $this->seed([RbacSeeder::class, HeroSlideSeeder::class, SponsorSeeder::class]);
});

it('allows super admin to view, update, and reset display settings and applies limits on home', function (): void {
    $superAdmin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();

    $this->actingAs($superAdmin)
        ->get('/admin/display-settings')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/DisplaySettings/Index')
            ->where('settings.hero_max_slides', 5)
            ->where('settings.sponsors_direction', 'ltr'));

    $payload = SiteSetting::defaultDisplaySettings();
    $payload['hero_max_slides'] = 2;
    $payload['slideshow_interval_ms'] = 3000;
    $payload['sponsors_direction'] = 'rtl';
    $payload['sponsors_speed_seconds'] = 18;
    $payload['sponsors_max_items'] = 4;

    $this->actingAs($superAdmin)
        ->put('/admin/display-settings', $payload)
        ->assertRedirect();

    $this->get('/en')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Public/Home')
            ->has('heroSlides', 2)
            ->has('sponsors', 4)
            ->where('displaySettings.slideshow_interval_ms', 3000)
            ->where('displaySettings.sponsors_direction', 'rtl')
            ->where('displaySettings.sponsors_speed_seconds', 18));

    $this->actingAs($superAdmin)
        ->post('/admin/display-settings/reset')
        ->assertRedirect();

    expect(SiteSetting::displaySettings()['hero_max_slides'])->toBe(5);
});

it('forbids non-super-admin users from accessing or updating display settings', function (): void {
    $editor = User::query()->where('email', 'editor@bongdinagro.com')->firstOrFail();

    $this->actingAs($editor)
        ->get('/admin/display-settings')
        ->assertForbidden();

    $this->actingAs($editor)
        ->put('/admin/display-settings', SiteSetting::defaultDisplaySettings())
        ->assertForbidden();
});
