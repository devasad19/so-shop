<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\BusinessUser;
use App\Models\BusinessSetting;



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
    View::composer('apps.shop_master', function ($view) {

        $shopSettings = [
            'theme_color' => 'green',
            'theme_mode' => 'light',
            'sidebar_style' => 'expanded',
        ];

        if (auth()->check()) {

            $membership = BusinessUser::where('user_id', auth()->id())
                ->where('role', 'owner')
                ->where('status', 'active')
                ->first();

            if ($membership) {
                $savedSettings = BusinessSetting::where(
                    'business_id',
                    $membership->business_id
                )
                ->whereIn('setting_key', [
                    'theme_color',
                    'theme_mode',
                    'sidebar_style',
                ])
                ->pluck('setting_value', 'setting_key')
                ->toArray();

                $shopSettings = array_merge(
                    $shopSettings,
                    $savedSettings
                );
            }
        }

        $themeColors = [
            'blue'   => '#2563eb',
            'green'  => '#059669',
            'purple' => '#9333ea',
            'orange' => '#ea580c',
            'teal'   => '#0d9488',
            'red'    => '#dc2626',
            'indigo' => '#4f46e5',
            'rose'   => '#e11d48',
        ];

        $view->with('shopSettings', $shopSettings);

        $view->with(
            'themeColorHex',
            $themeColors[$shopSettings['theme_color']] ?? '#059669'
        );
    });
}


}
