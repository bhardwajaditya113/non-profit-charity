<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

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
        Paginator::useBootstrap();

        // Only load settings if table exists
        if (Schema::hasTable('settings')) {
            $setting_data = Setting::where('id',1)->first();
            
            // Create default settings if none exist
            if (!$setting_data) {
                $setting_data = new Setting();
                $setting_data->id = 1;
                $setting_data->logo = 'logo.png';
                $setting_data->favicon = 'favicon.png';
                $setting_data->banner = 'banner.jpg';
                $setting_data->top_phone = '+1-234-567-8900';
                $setting_data->top_email = 'info@charity.org';
                $setting_data->cta_heading = 'Support Our Cause';
                $setting_data->cta_text = 'Your donation makes a difference';
                $setting_data->cta_button_text = 'Donate Now';
                $setting_data->cta_button_url = '/fundraisers';
                $setting_data->cta_status = 'Show';
                $setting_data->footer_address = '123 Charity Street, City, Country';
                $setting_data->footer_phone = '+1-234-567-8900';
                $setting_data->footer_email = 'info@charity.org';
                $setting_data->copyright = '© 2026 Charity Platform. All rights reserved.';
                $setting_data->map = '';
                $setting_data->facebook = '#';
                $setting_data->twitter = '#';
                $setting_data->youtube = '#';
                $setting_data->linkedin = '#';
                $setting_data->instagram = '#';
                $setting_data->save();
            }
            
            view()->share('global_setting_data', $setting_data);
        } else {
            // Fallback if table doesn't exist
            $default_setting = new Setting();
            $default_setting->banner = 'banner.jpg';
            $default_setting->logo = 'logo.png';
            $default_setting->favicon = 'favicon.png';
            view()->share('global_setting_data', $default_setting);
        }
    }
}
