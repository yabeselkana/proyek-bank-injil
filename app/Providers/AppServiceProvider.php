<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\View::composer(['layouts.site', 'home', 'page', 'blog', 'schedule', 'portal.login'], function ($view) {
            $view->with('sections', \App\Models\Section::all()->keyBy('key'));
        });
        \Illuminate\Support\Facades\Date::setLocale('id');
    }
}
