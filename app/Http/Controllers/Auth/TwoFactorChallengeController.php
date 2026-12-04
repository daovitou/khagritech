<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class TwoFactorChallengeController extends Controller
{
    public function __construct(
        private readonly TwoFactorService $twoFactor,
        private readonly ActivityLogger $logger,
    ) {}

    public function create(Request $request): Response|RedirectResponse
    {
        if (! $request->session()->has('two_factor.user_id')) {
            return redirect()->route('login');
        }

        return Inertia::render('Auth/TwoFactorChallenge');
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('two_factor.user_id');
        if (! is_string($userId)) {
            return redirect()->route('login');
        }

        $user = User::query()->find($userId);
        if (! $user instanceof User || ! $user->hasTwoFactorEnabled() || ! $user->is_active) {
            $request->session()->forget(['two_factor.user_id', 'two_factor.remember']);

            return redirect()->route('login');
        }

        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:20'],
            'recovery_code' => ['nullable', 'string', 'max:40'],
        ]);

        $code = trim((string) ($validated['code'] ?? ''));
        $recoveryCode = strtoupper(trim((string) ($validated['recovery_code'] ?? '')));

        $verified = false;
        if ($code !== '' && is_string($user->two_factor_secret)) {
            $verified = $this->twoFactor->verifyCode($user->two_factor_secret, $code);
        } elseif ($recoveryCode !== '') {
            $codes = $user->two_factor_recovery_codes ?? [];
            $index = array_search($recoveryCode, $codes, true);
            if ($index !== false) {
                unset($codes[$index]);
                $user->forceFill([
                    'two_factor_recovery_codes' => array_values($codes),
                ])->save();
                $verified = true;
            }
        }

        if (! $verified) {
            $field = $recoveryCode !== '' ? 'recovery_code' : 'code';

            throw ValidationException::withMessages([
                $field => 'The provided two-factor authentication code is invalid.',
            ]);
        }

        $remember = (bool) $request->session()->get('two_factor.remember', false);
        $request->session()->forget(['two_factor.user_id', 'two_factor.remember']);

        Auth::login($user, $remember);
        $request->session()->regenerate();
        $this->logger->logModel('web-login-2fa', $user, [], $user);

        return redirect()->intended(route('admin.dashboard'));
    }
}
