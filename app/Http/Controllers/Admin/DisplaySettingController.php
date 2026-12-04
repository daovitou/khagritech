<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DisplaySetting\UpdateDisplaySettingRequest;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DisplaySettingController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasRole('super-admin'), 403);

        return Inertia::render('Admin/DisplaySettings/Index', [
            'settings' => SiteSetting::displaySettings(),
            'defaults' => SiteSetting::defaultDisplaySettings(),
        ]);
    }

    public function update(UpdateDisplaySettingRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();
        $validated['admin_sidebar_style'] = $validated['admin_sidebar_style'] ?? 'classic';

        $setting = SiteSetting::withTrashed()->updateOrCreate(
            ['key' => SiteSetting::DISPLAY_KEY],
            [
                'row_no' => 2,
                'value' => $validated,
                'deleted_at' => null,
            ],
        );

        $logger->logModel('update', $setting, ['key' => SiteSetting::DISPLAY_KEY]);

        return back()->with('success', 'Display & slideshow settings updated.');
    }

    public function reset(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasRole('super-admin'), 403);

        $setting = SiteSetting::withTrashed()->updateOrCreate(
            ['key' => SiteSetting::DISPLAY_KEY],
            [
                'row_no' => 2,
                'value' => SiteSetting::defaultDisplaySettings(),
                'deleted_at' => null,
            ],
        );

        $logger->logModel('reset', $setting, ['key' => SiteSetting::DISPLAY_KEY]);

        return back()->with('success', 'Display & slideshow settings reset to defaults.');
    }
}
