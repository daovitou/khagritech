<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Theme\UpdateThemeSettingRequest;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ThemeController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasPermission('settings.view'), 403);

        return Inertia::render('Admin/Theme/Index', [
            'colors' => SiteSetting::themeColors(),
            'defaults' => SiteSetting::defaultThemeColors(),
        ]);
    }

    public function update(UpdateThemeSettingRequest $request, ActivityLogger $logger): RedirectResponse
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

        return back()->with('success', 'Website theme colors updated.');
    }

    public function reset(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->allowsAbilityAndPermission('settings.update'), 403);

        $setting = SiteSetting::withTrashed()->updateOrCreate(
            ['key' => SiteSetting::THEME_KEY],
            [
                'row_no' => 1,
                'value' => SiteSetting::defaultThemeColors(),
                'deleted_at' => null,
            ],
        );

        $logger->logModel('reset', $setting, ['key' => SiteSetting::THEME_KEY]);

        return back()->with('success', 'Website theme colors reset to defaults.');
    }
}
