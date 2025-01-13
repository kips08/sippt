<?php

namespace App\Providers;

use App\Models\Pages;
use Illuminate\Support\ServiceProvider;
use App\Exceptions\Handler;
use Illuminate\Contracts\Debug\ExceptionHandler as ExceptionHandlerContract;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ExceptionHandlerContract::class, Handler::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        view()->composer('layouts.public', function ($view) {
            $pages = Pages::select('title', 'content')->where('code', 'BERANDA')->first();
            $view->with('pages', $pages);
        });
        \URL::forceScheme(env('APP_URL_SCHEME', 'https'));
    }
}
