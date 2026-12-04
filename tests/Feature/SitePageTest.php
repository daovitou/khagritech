<?php

use App\Models\SitePage;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Database\Seeders\SitePageSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    $this->seed([RbacSeeder::class, SitePageSeeder::class]);
});

it('renders seeded site pages on public routes and public api', function (): void {
    $this->get('/en/about')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Public/About')
            ->where('page.page_key', 'about')
            ->where('page.title', 'Science-Led Crop Nutrition for Cambodia’s Farmers'));

    $this->get('/en/privacy')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Public/Privacy')
            ->where('page.page_key', 'privacy'));

    $this->get('/en/terms')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Public/Terms')
            ->where('page.page_key', 'terms'));

    $this->getJson('/api/v1/pages/about?lang=km')
        ->assertOk()
        ->assertJsonPath('data.page_key', 'about')
        ->assertJsonPath('data.title', 'អាហារូបត្ថម្ភដំណាំផ្អែកលើវិទ្យាសាស្ត្រសម្រាប់កសិករកម្ពុជា');
});

it('allows admin to edit a system site page and reflects changes publicly', function (): void {
    $admin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();
    $about = SitePage::query()->where('page_key', 'about')->firstOrFail();

    $this->actingAs($admin)
        ->put("/admin/pages/{$about->id}", [
            'row_no' => 1,
            'page_key' => 'about',
            'is_active' => true,
            'translations' => [
                'km' => [
                    'title' => 'អំពី បង ឌីន អាហ្គ្រោ (កែសម្រួល)',
                    'slug' => 'about-bong-din-agro-km',
                    'subtitle' => 'ព័ត៌មានថ្មី',
                    'content' => 'ខ្លឹមសារថ្មី',
                    'sections' => [
                        ['title' => 'ផ្នែកទី ១', 'body' => 'សេចក្តីលម្អិតទី ១'],
                    ],
                ],
                'en' => [
                    'title' => 'Updated About Bong Din Agro',
                    'slug' => 'about-bong-din-agro',
                    'subtitle' => 'Updated subtitle from CMS',
                    'content' => 'Updated body content from CMS.',
                    'sections' => [
                        ['title' => 'Updated Section', 'body' => 'Updated section body'],
                    ],
                ],
            ],
        ])
        ->assertRedirect('/admin/pages');

    $this->get('/en/about')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('page.title', 'Updated About Bong Din Agro')
            ->where('page.sections.0.title', 'Updated Section'));
});

it('prevents deleting system site pages', function (): void {
    $admin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();
    $about = SitePage::query()->where('page_key', 'about')->firstOrFail();

    $this->actingAs($admin)
        ->delete("/admin/pages/{$about->id}")
        ->assertForbidden();

    expect(SitePage::query()->where('id', $about->id)->exists())->toBeTrue();
});

it('supports full 8-action lifecycle on custom site pages via sanctum api', function (): void {
    $admin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();
    $token = $admin->createToken('test', ['*'])->plainTextToken;

    $createRes = $this->withToken($token)
        ->postJson('/api/v1/manage/pages', [
            'row_no' => 10,
            'page_key' => 'quality-charter',
            'is_active' => true,
            'translations' => [
                'km' => [
                    'title' => 'ធម្មនុញ្ញគុណភាព',
                    'slug' => 'quality-charter-km',
                    'subtitle' => 'ស្តង់ដារគុណភាព',
                    'content' => 'ខ្លឹមសារគុណភាព',
                    'sections' => [['title' => 'ចំណុច ១', 'body' => 'លម្អិត']],
                ],
                'en' => [
                    'title' => 'Quality Charter',
                    'slug' => 'quality-charter',
                    'subtitle' => 'Our quality promise',
                    'content' => 'Charter details.',
                    'sections' => [['title' => 'Clause 1', 'body' => 'Details']],
                ],
            ],
        ])
        ->assertCreated();

    $id = $createRes->json('data.id');

    $this->withToken($token)->getJson("/api/v1/manage/pages/{$id}")->assertOk();

    $this->withToken($token)->deleteJson("/api/v1/manage/pages/{$id}")->assertOk();
    expect(SitePage::onlyTrashed()->where('id', $id)->exists())->toBeTrue();

    $this->withToken($token)->postJson("/api/v1/manage/pages/{$id}/restore")->assertOk();
    expect(SitePage::query()->where('id', $id)->exists())->toBeTrue();

    $this->withToken($token)
        ->postJson('/api/v1/manage/pages/bulk-delete', ['ids' => [$id]])
        ->assertOk()
        ->assertJsonPath('data.count', 1);

    $this->withToken($token)
        ->postJson('/api/v1/manage/pages/bulk-destroy', ['ids' => [$id]])
        ->assertOk()
        ->assertJsonPath('data.count', 1);

    expect(SitePage::withTrashed()->where('id', $id)->exists())->toBeFalse();
});
