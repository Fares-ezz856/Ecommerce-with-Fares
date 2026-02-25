<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use UserInterface;
use UserRepository;

class AppRepoProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(UserInterface::class,UserRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
