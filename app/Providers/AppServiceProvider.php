<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\CaseStudy;
use App\Models\Category;
use App\Models\Crop;
use App\Models\Dealer;
use App\Models\HeroSlide;
use App\Models\Inquiry;
use App\Models\MediaAsset;
use App\Models\PersonalAccessToken;
use App\Models\Post;
use App\Models\Product;
use App\Models\Role;
use App\Models\SitePage;
use App\Models\SocialLink;
use App\Models\Sponsor;
use App\Models\User;
use App\Policies\ActivityLogPolicy;
use App\Policies\CaseStudyPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\CropPolicy;
use App\Policies\DealerPolicy;
use App\Policies\HeroSlidePolicy;
use App\Policies\InquiryPolicy;
use App\Policies\MediaAssetPolicy;
use App\Policies\PostPolicy;
use App\Policies\ProductPolicy;
use App\Policies\RolePolicy;
use App\Policies\SitePagePolicy;
use App\Policies\SocialLinkPolicy;
use App\Policies\SponsorPolicy;
use App\Policies\UserPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureSanctum();
        $this->configurePolicies();
        $this->configureRateLimiters();
    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(10)
                ->mixedCase()
                ->letters()
                ->numbers()
            : null,
        );
    }

    protected function configureSanctum(): void
    {
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
    }

    protected function configurePolicies(): void
    {
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Crop::class, CropPolicy::class);
        Gate::policy(Post::class, PostPolicy::class);
        Gate::policy(CaseStudy::class, CaseStudyPolicy::class);
        Gate::policy(Dealer::class, DealerPolicy::class);
        Gate::policy(Inquiry::class, InquiryPolicy::class);
        Gate::policy(MediaAsset::class, MediaAssetPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(SitePage::class, SitePagePolicy::class);
        Gate::policy(HeroSlide::class, HeroSlidePolicy::class);
        Gate::policy(Sponsor::class, SponsorPolicy::class);
        Gate::policy(SocialLink::class, SocialLinkPolicy::class);
        Gate::policy(ActivityLog::class, ActivityLogPolicy::class);
    }

    protected function configureRateLimiters(): void
    {
        RateLimiter::for('login', function (Request $request): Limit {
            return Limit::perMinute(10)->by(
                Str::lower($request->string('email')->toString()).'|'.$request->ip()
            );
        });

        RateLimiter::for('inquiries', function (Request $request): Limit {
            return Limit::perMinute(10)->by($request->ip() ?? 'unknown');
        });
    }
}
