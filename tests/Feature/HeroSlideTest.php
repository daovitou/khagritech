<?php

use App\Models\HeroSlide;
use App\Models\User;
use Database\Seeders\HeroSlideSeeder;
use Database\Seeders\RbacSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    $this->seed([RbacSeeder::class, HeroSlideSeeder::class]);
});

it('renders seeded hero slides on public home and public api', function (): void {
    $this->get('/en')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Public/Home')
            ->has('heroSlides', 3));

    $this->getJson('/api/v1/slides')
        ->assertOk()
        ->assertJsonCount(3, 'data');
});

it('supports full 8-action lifecycle on hero slides via admin and sanctum api', function (): void {
    $admin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();

    $this->actingAs($admin)->get('/admin/slides')->assertOk();

    $token = $admin->createToken('test', ['*'])->plainTextToken;

    $createRes = $this->withToken($token)
        ->postJson('/api/v1/manage/slides', [
            'row_no' => 10,
            'slide_type' => 'custom',
            'cta_url' => '/products',
            'is_active' => true,
            'translations' => [
                'km' => [
                    'badge' => 'ប្រូម៉ូសិន',
                    'title' => 'ស្លាយថ្មី',
                    'subtitle' => 'សេចក្តីពន្យល់',
                    'cta_label' => 'មើលឥឡូវ',
                ],
                'en' => [
                    'badge' => 'Promo',
                    'title' => 'New Slide',
                    'subtitle' => 'Slide subtitle',
                    'cta_label' => 'Explore',
                ],
            ],
        ])
        ->assertCreated();

    $id = $createRes->json('data.id');

    $this->withToken($token)->deleteJson("/api/v1/manage/slides/{$id}")->assertOk();
    expect(HeroSlide::onlyTrashed()->where('id', $id)->exists())->toBeTrue();

    $this->withToken($token)->postJson("/api/v1/manage/slides/{$id}/restore")->assertOk();
    expect(HeroSlide::query()->where('id', $id)->exists())->toBeTrue();

    $this->withToken($token)
        ->postJson('/api/v1/manage/slides/bulk-delete', ['ids' => [$id]])
        ->assertOk();

    $this->withToken($token)
        ->postJson('/api/v1/manage/slides/bulk-destroy', ['ids' => [$id]])
        ->assertOk();

    expect(HeroSlide::withTrashed()->where('id', $id)->exists())->toBeFalse();
});
