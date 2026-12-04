<?php

use App\Models\Inquiry;
use Database\Seeders\AgriculturalCatalogSeeder;
use Database\Seeders\RbacSeeder;

beforeEach(function (): void {
    $this->seed([RbacSeeder::class, AgriculturalCatalogSeeder::class]);
});

it('renders bilingual public pages in khmer and english', function (string $path): void {
    $this->get($path)->assertOk();
})->with([
    '/km',
    '/en',
    '/km/about',
    '/en/about',
    '/km/products',
    '/en/products',
    '/km/products/bong-din-pro-grow-16-16-8-km',
    '/en/products/bong-din-pro-grow-16-16-8',
    '/km/news',
    '/en/news',
    '/km/case-studies',
    '/en/case-studies',
    '/km/dealers',
    '/en/dealers',
    '/km/contact',
    '/en/contact',
    '/km/privacy',
    '/en/terms',
]);

it('validates public inquiry submission with localized errors and persists valid inquiry', function (): void {
    $invalidKm = $this->post('/km/contact', [
        'inquiry_type' => 'general',
        'full_name' => '',
        'phone' => 'bad',
        'subject' => '',
        'message' => '',
    ]);

    $invalidKm->assertSessionHasErrors(['full_name', 'phone', 'subject', 'message']);

    $valid = $this->post('/en/contact', [
        'inquiry_type' => 'quotation',
        'full_name' => 'Sokha Dara',
        'phone' => '+855 12 345 678',
        'email' => 'sokha@example.com',
        'province' => 'Battambang',
        'subject' => 'Need 5 tons NPK 16-16-8',
        'message' => 'Please send wholesale quotation for 5 tons delivered to Sangkae.',
    ]);

    $valid->assertRedirect('/en/contact');
    $valid->assertSessionHas('success');

    $inquiry = Inquiry::query()->where('full_name', 'Sokha Dara')->first();
    expect($inquiry)->not->toBeNull();
    expect($inquiry?->id)->toMatch('/^[0-9a-f-]{36}$/i');
    expect($inquiry?->row_no)->toBe(0);
});
