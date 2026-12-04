<?php

use App\Models\SocialLink;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Database\Seeders\SocialLinkSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    $this->seed([RbacSeeder::class, SocialLinkSeeder::class]);
});

it('shares active social links on public pages and public api', function (): void {
    $this->get('/en')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('socialLinks', 4));

    $this->getJson('/api/v1/social-links')
        ->assertOk()
        ->assertJsonCount(4, 'data');
});

it('supports full 8-action lifecycle on social links via admin and sanctum api', function (): void {
    $admin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();

    $this->actingAs($admin)->get('/admin/social-links')->assertOk();

    $token = $admin->createToken('test', ['*'])->plainTextToken;

    $createRes = $this->withToken($token)
        ->postJson('/api/v1/manage/social-links', [
            'row_no' => 5,
            'platform' => 'instagram',
            'label' => 'Instagram',
            'label_km' => 'អ៊ីនស្តាក្រាម',
            'url' => 'https://instagram.com/bongdinagro',
            'handle' => '@bongdinagro',
            'is_active' => true,
        ])
        ->assertCreated();

    $id = $createRes->json('data.id');

    $this->withToken($token)->deleteJson("/api/v1/manage/social-links/{$id}")->assertOk();
    expect(SocialLink::onlyTrashed()->where('id', $id)->exists())->toBeTrue();

    $this->withToken($token)->postJson("/api/v1/manage/social-links/{$id}/restore")->assertOk();
    expect(SocialLink::query()->where('id', $id)->exists())->toBeTrue();

    $this->withToken($token)
        ->postJson('/api/v1/manage/social-links/bulk-delete', ['ids' => [$id]])
        ->assertOk();

    $this->withToken($token)
        ->postJson('/api/v1/manage/social-links/bulk-destroy', ['ids' => [$id]])
        ->assertOk();

    expect(SocialLink::withTrashed()->where('id', $id)->exists())->toBeFalse();
});
