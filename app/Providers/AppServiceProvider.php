<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Intervention\Image\ImageManager;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(ImageManager::class, function () {
            return ImageManager::gd();
        });

        if (! class_exists('FantasyLeague')) {
            class_alias(\App\FantasyLeague::class, 'FantasyLeague');
        }
    }
}
