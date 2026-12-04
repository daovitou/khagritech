<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\AgriculturalCatalogSeeder;
use Database\Seeders\RbacSeeder;
use Laravel\Sanctum\Sanctum;

beforeEach(function (): void {
    $this->seed([RbacSeeder::class, AgriculturalCatalogSeeder::class]);
});

it('serves bilingual public catalog api endpoints respecting Accept-Language and lang query', function (): void {
    $kmResponse = $this->withHeaders(['Accept-Language' => 'km'])->getJson('/api/v1/products');
    $kmResponse->assertOk()
        ->assertJsonStructure(['data', 'meta', 'message', 'errors'])
        ->assertJsonPath('meta.locale', 'km');

    $enResponse = $this->getJson('/api/v1/products?lang=en');
    $enResponse->assertOk()
        ->assertJsonPath('meta.locale', 'en');
});

it('authenticates via sanctum login, inspects me, and revokes tokens', function (): void {
    $login = $this->postJson('/api/v1/auth/login', [
        'email' => 'admin@bongdinagro.com',
        'password' => 'Password123!',
        'device_name' => 'pest-mobile',
    ]);

    $login->assertOk()
        ->assertJsonStructure(['data' => ['token', 'token_type', 'abilities', 'user']]);

    $token = $login->json('data.token');

    $this->withToken($token)->getJson('/api/v1/auth/me')
        ->assertOk()
        ->assertJsonPath('data.email', 'admin@bongdinagro.com');

    $this->withToken($token)->postJson('/api/v1/auth/logout')->assertOk();
});

it('enforces rbac and token abilities and supports full 8-action lifecycle on manage products api', function (): void {
    $editor = User::query()->where('email', 'editor@bongdinagro.com')->firstOrFail();
    Sanctum::actingAs($editor, ['posts.view']);

    // Editor lacks products.create permission
    $this->postJson('/api/v1/manage/products', [])->assertForbidden();

    $admin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();
    Sanctum::actingAs($admin, ['*']);

    $category = Category::query()->firstOrFail();

    // Validation failure in Khmer
    $this->withHeaders(['Accept-Language' => 'km'])
        ->postJson('/api/v1/manage/products', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['sku', 'translations.km.name', 'translations.en.name']);

    // Create (action 2)
    $create = $this->postJson('/api/v1/manage/products', [
        'row_no' => 99,
        'category_id' => $category->id,
        'sku' => 'BDA-TEST-001',
        'npk_formula' => '18-18-18',
        'formulation_type' => 'granular',
        'is_featured' => false,
        'is_active' => true,
        'translations' => [
            'km' => ['name' => 'ជីសាកល្បង', 'slug' => 'test-fert-km'],
            'en' => ['name' => 'Test Fertilizer', 'slug' => 'test-fert-en'],
        ],
    ]);

    $create->assertCreated();
    $productId = $create->json('data.id');

    // View (action 1) & Update (action 3)
    $this->getJson("/api/v1/manage/products/{$productId}")->assertOk();
    $this->putJson("/api/v1/manage/products/{$productId}", [
        'row_no' => 5,
        'category_id' => $category->id,
        'sku' => 'BDA-TEST-001',
        'npk_formula' => '19-19-19',
        'formulation_type' => 'granular',
        'is_featured' => true,
        'is_active' => true,
        'translations' => [
            'km' => ['name' => 'ជីសាកល្បងថ្មី', 'slug' => 'test-fert-km'],
            'en' => ['name' => 'Test Fertilizer Updated', 'slug' => 'test-fert-en'],
        ],
    ])->assertOk();

    // Reorder
    $this->postJson('/api/v1/manage/products/reorder', [
        'items' => [['id' => $productId, 'row_no' => 2]],
    ])->assertOk();
    expect(Product::query()->findOrFail($productId)->row_no)->toBe(2);

    // Soft Delete (action 4) -> Trash -> Restore (action 5) -> Destroy (action 6)
    $this->deleteJson("/api/v1/manage/products/{$productId}")->assertOk();
    expect(Product::onlyTrashed()->find($productId))->not->toBeNull();

    $this->postJson("/api/v1/manage/products/{$productId}/restore")->assertOk();
    expect(Product::query()->find($productId))->not->toBeNull();

    // Bulk delete (action 7) & Bulk destroy (action 8)
    $this->postJson('/api/v1/manage/products/bulk-delete', ['ids' => [$productId]])->assertOk();
    $this->postJson('/api/v1/manage/products/bulk-destroy', ['ids' => [$productId]])->assertOk();
    expect(Product::withTrashed()->find($productId))->toBeNull();
});
