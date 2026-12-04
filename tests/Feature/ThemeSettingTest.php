<?php

use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    $this->seed([RbacSeeder::class]);
});

it('allows admin to view, update, and reset global website theme colors', function (): void {
    $admin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();

    $this->actingAs($admin)
        ->get('/admin/theme')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Theme/Index')
            ->where('colors.primary', '#0f3d2e'));

    $payload = SiteSetting::defaultThemeColors();
    $payload['primary'] = '#065f46';
    $payload['accent'] = '#f59e0b';

    $this->actingAs($admin)
        ->put('/admin/theme', $payload)
        ->assertRedirect();

    expect(SiteSetting::themeColors()['primary'])->toBe('#065f46');

    $this->getJson('/api/v1/theme')
        ->assertOk()
        ->assertJsonPath('data.primary', '#065f46')
        ->assertJsonPath('data.accent', '#f59e0b');

    $this->actingAs($admin)
        ->post('/admin/theme/reset')
        ->assertRedirect();

    expect(SiteSetting::themeColors()['primary'])->toBe('#0f3d2e');
});

it('rejects invalid hex colors and unauthorized users on theme update', function (): void {
    $admin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();
    $editor = User::query()->where('email', 'editor@bongdinagro.com')->firstOrFail();

    $payload = SiteSetting::defaultThemeColors();
    $payload['primary'] = 'not-a-hex';

    $this->actingAs($admin)
        ->put('/admin/theme', $payload)
        ->assertSessionHasErrors('primary');

    $this->actingAs($editor)
        ->put('/admin/theme', SiteSetting::defaultThemeColors())
        ->assertForbidden();
});
