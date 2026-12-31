<?php

namespace App\Providers;

use App\Models\Menu;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        Paginator::useBootstrapFive();

        $setting = null;
        try {
            DB::statement("SET time_zone = '+07:00'");
            $setting = Setting::with('translations')->find(1);

            if ($setting) {
                $overrides = [];
                if (!empty($setting->google_client_id)) {
                    $overrides['services.google.client_id'] = $setting->google_client_id;
                }
                if (!empty($setting->google_client_secret)) {
                    $overrides['services.google.client_secret'] = $setting->google_client_secret;
                }
                if (!empty($setting->google_redirect)) {
                    $overrides['services.google.redirect'] = $setting->google_redirect;
                }
                if (!empty($setting->mapbox_token)) {
                    $overrides['services.mapbox.token'] = $setting->mapbox_token;
                }
                if (!empty($overrides)) {
                    config($overrides);
                }
            }
        } catch (\Throwable $e) {
            // Skip if DB not ready during artisan package discovery
        }

        View::composer(['layout.*', 'pages.*'], function ($view) use ($setting) {
            $resolvedSetting = $setting ?: Setting::with('translations')->find(1);
            $menu = Menu::withNewsPages(Menu::withProjects3d(
                Menu::with('translations')->orderBy('view', 'asc')->get(),
                app(\App\Services\SsoAuthService::class)->isStaffSignedIn()
            ));

            $view->with([
                'setting' => $resolvedSetting,
                'menu' => $menu,
            ]);
        });
    }
}
