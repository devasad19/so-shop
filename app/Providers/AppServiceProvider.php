<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\BusinessSetting;
use App\Models\BusinessUser;
use Illuminate\Support\Facades\Storage;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer([
            'apps.shop_master',
            'apps.portal_master',
        ], function ($view) {

            $defaults = [
                'shop_name' => 'OS Shop',
                'shop_phone' => '',
                'shop_email' => '',
                'shop_website' => '',
                'shop_address' => '',
                'shop_logo' => '',

                'invoice_prefix' => 'INV',
                'invoice_print_size' => 'A4',
                'default_payment_method' => 'cash',
                'allow_sale_due' => '1',
                'allow_discount' => '1',

                'low_stock_quantity' => '5',
                'currency' => 'BDT',
                'financial_year_start' => '01-01',
                'allow_negative_stock' => '0',

                'theme_color' => 'green',
                'theme_mode' => 'light',
                'sidebar_style' => 'expanded',
            ];

            $shopSettings = $defaults;
            $businessId = null;

            if (auth()->check()) {

                $membership = BusinessUser::where('user_id', auth()->id())
                    ->where('role', 'owner')
                    ->where('status', 'active')
                    ->first();

                if ($membership) {
                    $businessId = $membership->business_id;

                    $savedSettings = BusinessSetting::where(
                        'business_id',
                        $businessId
                    )->pluck('setting_value', 'setting_key')->toArray();

                    $shopSettings = array_merge(
                        $defaults,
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

            $themeColorHex = $themeColors[
                $shopSettings['theme_color']
            ] ?? '#059669';

            $shopLogoUrl = !empty($shopSettings['shop_logo'])
                ? asset(
        'storage/app/public/' . $shopSettings['shop_logo']
    )
                : null;

            $view->with([
                'shopSettings' => $shopSettings,
                'settings' => $shopSettings,
                'themeColorHex' => $themeColorHex,
                'shopLogoUrl' => $shopLogoUrl,
                'businessId' => $businessId,
            ]);
        });
    }
}