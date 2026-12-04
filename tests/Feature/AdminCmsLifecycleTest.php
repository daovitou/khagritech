<?php

use App\Models\MediaAsset;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\AgriculturalCatalogSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    $this->seed([RbacSeeder::class, AgriculturalCatalogSeeder::class]);
});

it('prevents unauthorized editor from destroying products or deleting self', function (): void {
    $editor = User::query()->where('email', 'editor@bongdinagro.com')->firstOrFail();
    $product = Product::query()->firstOrFail();

    $this->actingAs($editor)
        ->delete("/admin/products/{$product->id}/destroy")
        ->assertForbidden();

    $admin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();
    $this->actingAs($admin)
        ->delete("/admin/users/{$admin->id}")
        ->assertForbidden();
});

it('uploads media asset and preserves file on soft delete while cleaning up on force destroy', function (): void {
    Storage::fake('public');
    $admin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();

    $file = UploadedFile::fake()->image('fertilizer-bag.jpg', 800, 800);

    $this->actingAs($admin)
        ->post('/admin/media', [
            'file' => $file,
            'collection' => 'products',
            'alt_en' => 'Fertilizer bag',
            'row_no' => 1,
        ])
        ->assertRedirect();

    $asset = MediaAsset::query()->latest('created_at')->firstOrFail();
    Storage::disk('public')->assertExists($asset->path);

    // Soft delete preserves physical file
    $this->actingAs($admin)->delete("/admin/media/{$asset->id}")->assertRedirect();
    Storage::disk('public')->assertExists($asset->path);

    // Restore works
    $this->actingAs($admin)->post("/admin/media/{$asset->id}/restore")->assertRedirect();
    expect($asset->fresh()?->deleted_at)->toBeNull();

    // Permanent destroy deletes unreferenced physical file
    $this->actingAs($admin)->delete("/admin/media/{$asset->id}/destroy")->assertRedirect();
    Storage::disk('public')->assertMissing($asset->path);
});

it('switches admin locale between km and en and shares localized translations', function (): void {
    $admin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();

    $this->actingAs($admin)->post('/locale/en')->assertRedirect();
    $this->actingAs($admin)->get('/admin')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('locale', 'en')
            ->where('translations', fn ($translations): bool => $translations['admin.dashboard'] === 'Dashboard')
        );

    $this->actingAs($admin)->post('/locale/km')->assertRedirect();
    $this->actingAs($admin)->get('/admin')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('locale', 'km')
            ->where('translations', fn ($translations): bool => $translations['admin.dashboard'] === 'ផ្ទាំងគ្រប់គ្រង')
        );
});
