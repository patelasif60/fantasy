<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Intervention\Image\ImageManager;
use Stripe\StripeClient;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Locally the site can be opened at several addresses, so uploaded images must use the current one
        if ($this->app->isLocal() && ! $this->app->runningInConsole()) {
            config(['filesystems.disks.public.url' => asset('storage')]);
        }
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

        $this->app->bind(StripeClient::class, function () {
            return new StripeClient(['api_key' => config('services.stripe.secret') ?: null, 'max_network_retries' => 2]);
        });

        if (! class_exists('FantasyLeague')) {
            class_alias(\App\FantasyLeague::class, 'FantasyLeague');
        }
    }
}
