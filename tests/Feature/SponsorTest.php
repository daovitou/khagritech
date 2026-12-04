<?php

use App\Models\Sponsor;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Database\Seeders\SponsorSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    $this->seed([RbacSeeder::class, SponsorSeeder::class]);
});

it('renders seeded sponsors on public home and public api', function (): void {
    $this->get('/en')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Public/Home')
            ->has('sponsors', 8));

    $this->getJson('/api/v1/sponsors')
        ->assertOk()
        ->assertJsonCount(8, 'data');
});

it('supports full 8-action lifecycle on sponsors via admin and sanctum api', function (): void {
    $admin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();

    $this->actingAs($admin)->get('/admin/sponsors')->assertOk();

    $token = $admin->createToken('test', ['*'])->plainTextToken;

    $createRes = $this->withToken($token)
        ->postJson('/api/v1/manage/sponsors', [
            'row_no' => 9,
            'name' => 'AgriTech Cambodia',
            'name_km' => 'អាហ្គ្រីតិច កម្ពុជា',
            'website_url' => 'https://example.com',
            'is_active' => true,
        ])
        ->assertCreated();

    $id = $createRes->json('data.id');

    $this->withToken($token)->deleteJson("/api/v1/manage/sponsors/{$id}")->assertOk();
    expect(Sponsor::onlyTrashed()->where('id', $id)->exists())->toBeTrue();

    $this->withToken($token)->postJson("/api/v1/manage/sponsors/{$id}/restore")->assertOk();
    expect(Sponsor::query()->where('id', $id)->exists())->toBeTrue();

    $this->withToken($token)
        ->postJson('/api/v1/manage/sponsors/bulk-delete', ['ids' => [$id]])
        ->assertOk();

    $this->withToken($token)
        ->postJson('/api/v1/manage/sponsors/bulk-destroy', ['ids' => [$id]])
        ->assertOk();

    expect(Sponsor::withTrashed()->where('id', $id)->exists())->toBeFalse();
});
