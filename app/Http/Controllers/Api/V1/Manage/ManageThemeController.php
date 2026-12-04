<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\Theme\UpdateThemeSettingRequest;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ManageThemeController extends BaseManageApiController
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->allowsAbilityAndPermission('settings.view'), 403);

        return $this->successResponse([
            'colors' => SiteSetting::themeColors(),
            'defaults' => SiteSetting::defaultThemeColors(),
        ]);
    }

    public function update(UpdateThemeSettingRequest $request, ActivityLogger $logger): JsonResponse
    {
        $setting = SiteSetting::withTrashed()->updateOrCreate(
            ['key' => SiteSetting::THEME_KEY],
            [
                'row_no' => 1,
                'value' => $request->validated(),
                'deleted_at' => null,
            ],
        );

        $logger->logModel('update', $setting, ['key' => SiteSetting::THEME_KEY]);

        return $this->successResponse(SiteSetting::themeColors(), 'Theme colors updated.');
    }
}
