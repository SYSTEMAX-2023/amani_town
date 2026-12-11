<?php

namespace App\Providers;

use App\Models\Company;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Throwable;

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
        //Blade permission directive
        Blade::if('canPerm', static function ($moduleOrSlug, $submodule = null, $action = null) {
            $user = auth()->user();
            if (!$user) return false;

            // allow pipe-separated string or array input
            if (is_string($moduleOrSlug) && Str::contains($moduleOrSlug, '|')) {
                $slugs = array_map('trim', explode('|', $moduleOrSlug));
            } elseif (is_array($moduleOrSlug)) {
                $slugs = $moduleOrSlug;
            } else {
                $slugs = [$moduleOrSlug];
            }

            foreach ($slugs as $slug) {
                if ($submodule === null && $action === null) {
                    if ($user->hasPermission($slug)) return true;
                } else {
                    if ($user->hasPerm($slug, $submodule, $action)) return true;
                }
            }

            return false;
        });

        // --- Bulk email rate limit (used by RateLimitedWithRedis middleware) ---
        RateLimiter::for('bulk-emails', function () {
            // Global bucket. If you want per-sender buckets:
            // return Limit::perMinute(60)->by('sender:'.(auth()->id() ?? 'system'));
            return Limit::perMinute(60)->by('bulk-emails');
        });

        // --- Share 'company' with all views (guarded + cached) ---
        try {
            // Don't assume the table exists during first install / migrations
            if (Schema::hasTable('companies')) {
                // Cache for 10 minutes to avoid a DB hit on every request
                $company = Cache::remember('app.company', 600, function () {
                    return Company::query()
                        ->select('id', 'company_name', 'address', 'logo', 'email', 'phone_one','region','ward','district') // trim to what views actually need
                        ->first();
                });
                View::share('company', $company);
            } else {
                View::share('company', null);
            }
        } catch (Throwable $e) {
            View::share('company', null);
        }
    }
}
