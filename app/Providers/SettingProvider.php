<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;

class SettingProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
public function boot(): void
{
  $setting = Setting::first();
  view()->share('settings', $setting);


}


}
