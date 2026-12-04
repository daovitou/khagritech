<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\Concerns\ApiResponses;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ApiLoginRequest;
use App\Http\Requests\Auth\ApiRegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\PersonalAccessToken;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponses;

    public function __construct(private readonly ActivityLogger $logger) {}

    public function login(ApiLoginRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::query()
            ->with('roles.permissions')
            ->where('email', $validated['email'])
            ->first();

        if (! $user instanceof User || ! Hash::check((string) $validated['password'], $user->password)) {
            return $this->errorResponse(
                message: __('auth.failed'),
                status: 422,
                errors: ['email' => [__('auth.failed')]],
            );
        }

        if (! $user->is_active) {
            return $this->errorResponse(
                message: 'Account is inactive.',
                status: 403,
                errors: ['account' => ['This account has been deactivated.']],
            );
        }

        $allowedAbilities = $user->isSuperAdmin() ? ['*'] : $user->allPermissions();
        $requestedAbilities = $validated['abilities'] ?? null;

        if (is_array($requestedAbilities) && $requestedAbilities !== []) {
            $abilities = $user->isSuperAdmin()
                ? $requestedAbilities
                : array_values(array_intersect($requestedAbilities, $allowedAbilities));
        } else {
            $abilities = $allowedAbilities === [] ? ['basic'] : $allowedAbilities;
        }

        $deviceName = is_string($validated['device_name'] ?? null) && $validated['device_name'] !== ''
            ? $validated['device_name']
            : 'mobile-app';

        $token = $user->createToken($deviceName, $abilities);

        $this->logger->logModel('api-login', $user, ['device_name' => $deviceName], $user);

        return $this->successResponse(
            data: [
                'token' => $token->plainTextToken,
                'token_type' => 'Bearer',
                'abilities' => $abilities,
                'user' => (new UserResource($user))->resolve(),
            ],
            message: 'Authenticated successfully.',
        );
    }

    public function register(ApiRegisterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::query()->create([
            'row_no' => 0,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'is_active' => true,
        ]);

        $deviceName = is_string($validated['device_name'] ?? null) && $validated['device_name'] !== ''
            ? $validated['device_name']
            : 'mobile-app';

        $abilities = ['inquiries.create', 'products.view'];
        $token = $user->createToken($deviceName, $abilities);

        $this->logger->logModel('api-register', $user, ['device_name' => $deviceName], $user);

        return $this->successResponse(
            data: [
                'token' => $token->plainTextToken,
                'token_type' => 'Bearer',
                'abilities' => $abilities,
                'user' => (new UserResource($user->load('roles.permissions')))->resolve(),
            ],
            message: 'Registered successfully.',
            status: 201,
        );
    }

    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->loadMissing('roles.permissions');

        return $this->successResponse(
            data: (new UserResource($user))->resolve(),
            message: 'Current user profile.',
        );
    }

    public function logout(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $bearer = $request->bearerToken();

        if (is_string($bearer) && $bearer !== '') {
            PersonalAccessToken::findToken($bearer)?->delete();
        }

        $this->logger->logModel('api-logout', $user, [], $user);

        return $this->successResponse(message: 'Logged out from current device.');
    }

    public function logoutAll(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->tokens()->get()->each(function (PersonalAccessToken $token): void {
            $token->delete();
        });

        $this->logger->logModel('api-logout-all', $user, [], $user);

        return $this->successResponse(message: 'Revoked all active device tokens.');
    }
}
