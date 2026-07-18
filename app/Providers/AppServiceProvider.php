<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        \Carbon\Carbon::setLocale(config('app.locale'));

        View::composer('layouts.navigation', function ($view) {
            if (auth()->check()) {
                $view->with([
                    'unreadOffersCount' => auth()->user()->unreadOffersCount(),
                    'unreadMessagesCount' => auth()->user()->unreadMessagesCount(),
                ]);
            }
        });
    }
}