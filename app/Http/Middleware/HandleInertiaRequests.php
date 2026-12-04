<?php

namespace App\Http\Middleware;

use App\Models\Category;
use App\Models\Crop;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $userData = null;
        $permissions = [];
        $roles = [];

        if ($user instanceof User) {
            $user->loadMissing(['roles.permissions', 'avatar']);
            $permissions = $user->allPermissions();
            $roles = $user->roles->pluck('slug')->values()->all();
            $userData = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'avatar_id' => $user->avatar_id,
                'avatar_url' => $user->avatar?->url,
                'is_active' => $user->is_active,
                'two_factor_enabled' => $user->hasTwoFactorEnabled(),
                'roles' => $user->roles->map(fn ($role): array => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'slug' => $role->slug,
                ])->values()->all(),
            ];
        }

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'locale' => fn (): string => $this->resolveActiveLocale(),
            'supportedLocales' => SetLocale::SUPPORTED,
            'translations' => fn (): array => $this->loadJsonTranslations($this->resolveActiveLocale()),
            'navMenu' => fn (): array => $this->loadPublicNavMenu($this->resolveActiveLocale()),
            'socialLinks' => fn (): array => $this->loadPublicSocialLinks(),
            'themeColors' => fn (): array => SiteSetting::themeColors(),
            'siteConfig' => fn (): array => SiteSetting::siteConfig(),
            'adminSidebarStyle' => fn (): string => (string) (SiteSetting::displaySettings()['admin_sidebar_style'] ?? 'classic'),
            'flash' => [
                'success' => fn () => $request->hasSession() ? $request->session()->get('success') : null,
                'error' => fn () => $request->hasSession() ? $request->session()->get('error') : null,
            ],
            'auth' => [
                'user' => $userData,
                'roles' => $roles,
                'permissions' => $permissions,
            ],
        ];
    }

    protected function resolveActiveLocale(): string
    {
        $locale = app()->getLocale();

        return in_array($locale, SetLocale::SUPPORTED, true) ? $locale : 'km';
    }

    /**
     * @return array<string, string>
     */
    protected function loadJsonTranslations(string $locale): array
    {
        $path = lang_path($locale.'.json');
        if (! File::exists($path)) {
            return [];
        }

        $decoded = json_decode(File::get($path), true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @return array{categories: list<array{id: string, name: string, slug: string}>, crops: list<array{id: string, name: string, slug: string}>}
     */
    protected function loadPublicNavMenu(string $locale): array
    {
        if (! Schema::hasTable('categories') || ! Schema::hasTable('crops')) {
            return ['categories' => [], 'crops' => []];
        }

        $categories = Category::query()
            ->active()
            ->with('translations')
            ->ordered()
            ->limit(10)
            ->get()
            ->map(fn (Category $cat): array => [
                'id' => $cat->id,
                'name' => (string) ($cat->translated('name', $locale) ?? ''),
                'slug' => (string) ($cat->translated('slug', $locale) ?? $cat->id),
            ])
            ->values()
            ->all();

        $crops = Crop::query()
            ->active()
            ->with('translations')
            ->ordered()
            ->limit(10)
            ->get()
            ->map(fn (Crop $crop): array => [
                'id' => $crop->id,
                'name' => (string) ($crop->translated('name', $locale) ?? ''),
                'slug' => (string) ($crop->translated('slug', $locale) ?? $crop->id),
            ])
            ->values()
            ->all();

        return [
            'categories' => array_values($categories),
            'crops' => array_values($crops),
        ];
    }

    /**
     * @return list<array{id: string, platform: string, icon: string, icon_color: ?string, custom_icon_url: ?string, label: string, label_km: ?string, url: string, handle: ?string}>
     */
    protected function loadPublicSocialLinks(): array
    {
        if (! Schema::hasTable('social_links')) {
            return [];
        }

        return array_values(SocialLink::query()
            ->active()
            ->with(['customIcon'])
            ->ordered('platform')
            ->get()
            ->map(fn (SocialLink $link): array => [
                'id' => $link->id,
                'platform' => $link->platform,
                'icon' => $link->icon ?? $link->platform,
                'icon_color' => $link->icon_color,
                'custom_icon_url' => $link->customIcon?->url,
                'label' => $link->label,
                'label_km' => $link->label_km,
                'url' => $link->url,
                'handle' => $link->handle,
            ])
            ->all());
    }
}
