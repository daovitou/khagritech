<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\DisplaySetting\UpdateDisplaySettingRequest;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ManageDisplaySettingController extends BaseManageApiController
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasRole('super-admin'), 403);

        return $this->successResponse([
            'settings' => SiteSetting::displaySettings(),
            'defaults' => SiteSetting::defaultDisplaySettings(),
        ]);
    }

    public function update(UpdateDisplaySettingRequest $request, ActivityLogger $logger): JsonResponse
    {
        $setting = SiteSetting::withTrashed()->updateOrCreate(
            ['key' => SiteSetting::DISPLAY_KEY],
            [
                'row_no' => 2,
                'value' => $request->validated(),
                'deleted_at' => null,
            ],
        );

        $logger->logModel('update', $setting, ['key' => SiteSetting::DISPLAY_KEY]);

        return $this->successResponse(SiteSetting::displaySettings(), 'Display settings updated.');
    }
}
