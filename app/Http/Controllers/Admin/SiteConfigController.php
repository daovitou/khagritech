<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteConfig\UpdateSiteConfigRequest;
use App\Http\Resources\MediaAssetResource;
use App\Models\MediaAsset;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\LifecycleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SiteConfigController extends Controller
{
    public function __construct(private readonly LifecycleService $lifecycle) {}

    public function index(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasPermission('settings.view'), 403);

        return Inertia::render('Admin/SiteConfig/Index', [
            'config' => SiteSetting::siteConfig(),
            'defaults' => SiteSetting::defaultSiteConfig(),
            'mediaAssets' => MediaAssetResource::collection(MediaAsset::query()->ordered()->limit(60)->get())->resolve(),
        ]);
    }

    public function update(UpdateSiteConfigRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();
        unset($validated['logo'], $validated['og_image']);

        $validated['show_theme_toggle'] = $request->boolean('show_theme_toggle');
        $validated['show_language_switcher'] = $request->boolean('show_language_switcher');
        $validated['show_admin_button'] = $request->boolean('show_admin_button');
        $validated['robots_index'] = $request->boolean('robots_index');
        $validated['menu_items'] = array_map(
            static fn (array $item): array => [
                'key' => (string) $item['key'],
                'label_en' => (string) $item['label_en'],
                'label_km' => (string) $item['label_km'],
                'href' => (string) $item['href'],
                'visible' => filter_var($item['visible'] ?? true, FILTER_VALIDATE_BOOLEAN),
            ],
            $validated['menu_items'] ?? [],
        );

        if ($request->hasFile('logo')) {
            $asset = $this->lifecycle->storeUploadedMedia(
                file: $request->file('logo'),
                collection: 'site',
                uploadedBy: $request->user()?->id,
                altEn: $validated['site_name_en'],
                altKm: $validated['site_name_km'],
            );
            $validated['logo_id'] = $asset->id;
        }

        if ($request->hasFile('og_image')) {
            $asset = $this->lifecycle->storeUploadedMedia(
                file: $request->file('og_image'),
                collection: 'site',
                uploadedBy: $request->user()?->id,
                altEn: $validated['meta_title_en'] ?? $validated['site_name_en'],
                altKm: $validated['meta_title_km'] ?? $validated['site_name_km'],
            );
            $validated['og_image_id'] = $asset->id;
        }

        $setting = SiteSetting::withTrashed()->updateOrCreate(
            ['key' => SiteSetting::SITE_CONFIG_KEY],
            [
                'row_no' => 3,
                'value' => $validated,
                'deleted_at' => null,
            ],
        );

        $logger->logModel('update', $setting, ['key' => SiteSetting::SITE_CONFIG_KEY]);

        return back()->with('success', 'Site header, footer, menu & meta settings updated.');
    }

    public function reset(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->allowsAbilityAndPermission('settings.update'), 403);

        $setting = SiteSetting::withTrashed()->updateOrCreate(
            ['key' => SiteSetting::SITE_CONFIG_KEY],
            [
                'row_no' => 3,
                'value' => SiteSetting::defaultSiteConfig(),
                'deleted_at' => null,
            ],
        );

        $logger->logModel('reset', $setting, ['key' => SiteSetting::SITE_CONFIG_KEY]);

        return back()->with('success', 'Site settings reset to defaults.');
    }
}
