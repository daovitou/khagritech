<?php

use App\Models\User;
use App\Services\TwoFactorService;
use Database\Seeders\RbacSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    $this->seed(RbacSeeder::class);
});

it('allows authenticated user to update profile and change password', function (): void {
    $user = User::factory()->create([
        'password' => 'old-password-123',
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->get('/admin/profile')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Profile/Index')
            ->where('profileUser.email', $user->email));

    $this->actingAs($user)
        ->put('/admin/profile', [
            'name' => 'Updated Staff Name',
            'email' => 'updated.staff@bongdinagro.com',
            'phone' => '+855 99 111 222',
        ])
        ->assertRedirect();

    $user->refresh();
    expect($user->name)->toBe('Updated Staff Name')
        ->and($user->email)->toBe('updated.staff@bongdinagro.com')
        ->and($user->phone)->toBe('+855 99 111 222');

    Storage::fake('public');
    $this->actingAs($user)
        ->put('/admin/profile', [
            'name' => 'Updated Staff Name',
            'email' => 'updated.staff@bongdinagro.com',
            'phone' => '+855 99 111 222',
            'avatar' => UploadedFile::fake()->image('avatar.png', 200, 200),
        ])
        ->assertRedirect();

    $user->refresh();
    expect($user->avatar_id)->not->toBeNull();

    $this->actingAs($user)
        ->put('/admin/profile', [
            'name' => 'Updated Staff Name',
            'email' => 'updated.staff@bongdinagro.com',
            'phone' => '+855 99 111 222',
            'remove_avatar' => true,
        ])
        ->assertRedirect();

    $user->refresh();
    expect($user->avatar_id)->toBeNull();

    // Wrong current password rejected
    $this->actingAs($user)
        ->put('/admin/profile/password', [
            'current_password' => 'wrong-password',
            'password' => 'new-secure-password-456',
            'password_confirmation' => 'new-secure-password-456',
        ])
        ->assertSessionHasErrors('current_password');

    // Valid current password accepted
    $this->actingAs($user)
        ->put('/admin/profile/password', [
            'current_password' => 'old-password-123',
            'password' => 'new-secure-password-456',
            'password_confirmation' => 'new-secure-password-456',
        ])
        ->assertRedirect();

    $user->refresh();
    expect(Hash::check('new-secure-password-456', $user->password))->toBeTrue();
});

it('allows user to enable, confirm, log in with, and disable 2FA', function (): void {
    $user = User::factory()->create([
        'password' => 'secret-pass-123',
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->post('/admin/profile/two-factor/enable')
        ->assertRedirect();

    $user->refresh();
    expect($user->two_factor_secret)->not->toBeNull()
        ->and($user->hasTwoFactorEnabled())->toBeFalse();

    $this->actingAs($user)
        ->get('/admin/profile')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('pendingTwoFactor.secret', $user->two_factor_secret));

    $totp = app(TwoFactorService::class);
    $validCode = $totp->generateTotpAtCounter((string) $user->two_factor_secret, (int) floor(time() / 30));

    $this->actingAs($user)
        ->post('/admin/profile/two-factor/confirm', ['code' => $validCode])
        ->assertRedirect()
        ->assertSessionHas('recovery_codes');

    $user->refresh();
    expect($user->hasTwoFactorEnabled())->toBeTrue();

    // Test 2FA challenge during login
    $this->actingAs($user)->post('/logout');

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'secret-pass-123',
    ])->assertRedirect('/two-factor-challenge');

    $this->assertGuest();

    $this->post('/two-factor-challenge', ['code' => '000000'])
        ->assertSessionHasErrors('code');

    $this->post('/two-factor-challenge', ['code' => $validCode])
        ->assertRedirect('/admin');

    $this->assertAuthenticatedAs($user);

    // User disables 2FA themselves
    $this->actingAs($user)
        ->delete('/admin/profile/two-factor', ['current_password' => 'secret-pass-123'])
        ->assertRedirect();

    $user->refresh();
    expect($user->hasTwoFactorEnabled())->toBeFalse()
        ->and($user->two_factor_secret)->toBeNull();
});

it('allows super admin to reset 2FA for any user and forbids non-super-admin', function (): void {
    $superAdmin = User::query()->where('email', 'admin@bongdinagro.com')->firstOrFail();
    $otherUser = User::factory()->create(['is_active' => true]);
    $targetUser = User::factory()->create([
        'is_active' => true,
        'two_factor_secret' => 'JBSWY3DPEHPK3PXPJBSWY3DPEHPK3PXP',
        'two_factor_recovery_codes' => ['AAAA-BBBB'],
        'two_factor_confirmed_at' => now(),
    ]);

    $this->actingAs($otherUser)
        ->post("/admin/users/{$targetUser->id}/reset-two-factor")
        ->assertForbidden();

    $this->actingAs($superAdmin)
        ->post("/admin/users/{$targetUser->id}/reset-two-factor")
        ->assertRedirect();

    $targetUser->refresh();
    expect($targetUser->hasTwoFactorEnabled())->toBeFalse()
        ->and($targetUser->two_factor_secret)->toBeNull()
        ->and($targetUser->two_factor_recovery_codes)->toBeNull();
});
