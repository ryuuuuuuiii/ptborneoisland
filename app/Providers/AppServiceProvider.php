<?php

namespace App\Providers;

use App\Models\CompanySetting;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (app()->environment('production') || request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        View::composer('*', function ($view) {
            if (! app()->bound('shared_site_view_data')) {
                try {
                    $settings = CompanySetting::allMapped();
                } catch (Throwable) {
                    $settings = CompanySetting::defaults();
                }

                try {
                    $navProducts = Cache::remember('nav_products_list', 300, function () {
                        return Product::query()
                            ->whereIn('status', ['active', 'coming_soon'])
                            ->orderBy('sort_order')
                            ->orderBy('id')
                            ->get(['id', 'name', 'slug', 'status', 'badge_text', 'tagline']);
                    });
                } catch (Throwable) {
                    $navProducts = collect();
                }

                app()->instance('shared_site_view_data', [
                    'siteSettings' => $settings,
                    'navProducts' => $navProducts,
                ]);
            }

            $view->with(app('shared_site_view_data'));
        });

        // Admin badge counters only run on admin views (zero extra queries on public pages)
        View::composer(['layouts.admin', 'admin.*'], function ($view) {
            if (! app()->bound('shared_admin_view_data')) {
                try {
                    $newInquiryCount = Inquiry::query()->where('status', 'baru')->count();
                    $pendingReviewCount = Review::query()->where('is_approved', false)->count();
                } catch (Throwable) {
                    $newInquiryCount = 0;
                    $pendingReviewCount = 0;
                }

                app()->instance('shared_admin_view_data', [
                    'adminNewInquiryCount' => $newInquiryCount,
                    'adminPendingReviewCount' => $pendingReviewCount,
                ]);
            }

            $view->with(app('shared_admin_view_data'));
        });
    }
}
