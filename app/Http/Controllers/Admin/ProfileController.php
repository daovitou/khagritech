<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Profile\UpdatePasswordRequest;
use App\Http\Requests\Admin\Profile\UpdateProfileRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\LifecycleService;
use App\Services\QrCodeSvgService;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function __construct(
        private readonly TwoFactorService $twoFactor,
        private readonly QrCodeSvgService $qrCode,
        private readonly LifecycleService $lifecycle,
        private readonly ActivityLogger $logger,
    ) {}

    public function show(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $user->loadMissing(['roles', 'avatar']);

        $pendingTwoFactor = null;
        if (! $user->hasTwoFactorEnabled() && is_string($user->two_factor_secret) && $user->two_factor_secret !== '') {
            $issuer = (string) config('app.name', 'Bong Din Agro');
            $otpauthUrl = $this->twoFactor->getOtpAuthUrl($issuer, $user->email, $user->two_factor_secret);
            $pendingTwoFactor = [
                'secret' => $user->two_factor_secret,
                'otpauth_url' => $otpauthUrl,
                'qr_svg' => $this->qrCode->renderSvg($otpauthUrl, 210),
            ];
        }

        return Inertia::render('Admin/Profile/Index', [
            'profileUser' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'avatar_url' => $user->avatar?->url,
                'two_factor_enabled' => $user->hasTwoFactorEnabled(),
                'two_factor_confirmed_at' => $user->two_factor_confirmed_at?->toISOString(),
                'roles' => $user->roles->map(fn ($role): array => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'slug' => $role->slug,
                ])->values()->all(),
            ],
            'pendingTwoFactor' => $pendingTwoFactor,
            'recoveryCodes' => $request->session()->get('recovery_codes'),
        ]);
    }

    public function updateProfile(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $validated = $request->validated();
        $avatarId = $user->avatar_id;

        if ($request->boolean('remove_avatar')) {
            $avatarId = null;
        }

        if ($request->hasFile('avatar')) {
            $asset = $this->lifecycle->storeUploadedMedia(
                file: $request->file('avatar'),
                collection: 'avatars',
                uploadedBy: $user->id,
                altEn: (string) $validated['name'],
                altKm: (string) $validated['name'],
            );
            $avatarId = $asset->id;
        }

        $user->forceFill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'avatar_id' => $avatarId,
        ])->save();

        $this->logger->logModel('profile-update', $user, ['email' => $user->email], $user);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $validated = $request->validated();
        $user->forceFill([
            'password' => $validated['password'],
        ])->save();

        $this->logger->logModel('password-update', $user, [], $user);

        return back()->with('success', 'Password changed successfully.');
    }

    public function enableTwoFactor(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $user->forceFill([
            'two_factor_secret' => $this->twoFactor->generateSecret(),
            'two_factor_recovery_codes' => $this->twoFactor->generateRecoveryCodes(),
            'two_factor_confirmed_at' => null,
        ])->save();

        return back()->with('success', 'Scan the QR code with your Authenticator app and enter the 6-digit code to confirm.');
    }

    public function confirmTwoFactor(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ]);

        if (! is_string($user->two_factor_secret) || $user->two_factor_secret === '') {
            throw ValidationException::withMessages([
                'code' => 'Two-factor setup has not been initiated.',
            ]);
        }

        if (! $this->twoFactor->verifyCode($user->two_factor_secret, (string) $validated['code'])) {
            throw ValidationException::withMessages([
                'code' => 'The verification code is invalid or expired.',
            ]);
        }

        $user->forceFill([
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->logger->logModel('two-factor-enabled', $user, [], $user);

        return back()
            ->with('recovery_codes', $user->two_factor_recovery_codes ?? [])
            ->with('success', 'Two-factor authentication is now enabled.');
    }

    public function regenerateRecoveryCodes(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasTwoFactorEnabled(), 403);

        $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
        ]);

        $codes = $this->twoFactor->generateRecoveryCodes();
        $user->forceFill([
            'two_factor_recovery_codes' => $codes,
        ])->save();

        $this->logger->logModel('two-factor-recovery-regenerated', $user, [], $user);

        return back()
            ->with('recovery_codes', $codes)
            ->with('success', 'New recovery codes generated.');
    }

    public function disableTwoFactor(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        if ($user->hasTwoFactorEnabled()) {
            $request->validate([
                'current_password' => ['required', 'string', 'current_password'],
            ]);
        }

        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        $this->logger->logModel('two-factor-disabled', $user, [], $user);

        return back()->with('success', 'Two-factor authentication has been disabled.');
    }
}
