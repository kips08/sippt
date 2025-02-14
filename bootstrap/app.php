<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders()
    ->withRouting(
        // web: __DIR__.'/../routes/web.php',
        // api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
        using: function () {
            Route::prefix('api')
                ->middleware('api')
                ->namespace('App\Http\Controllers')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->namespace('App\Http\Controllers')
                ->group(base_path('routes/web.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
		
		$middleware->use([
			\App\Http\Middleware\CheckForMaintenanceMode::class,
			\Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
			\App\Http\Middleware\TrimStrings::class,
			\Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
			\App\Http\Middleware\TrustProxies::class,
		]);
		
		$middleware->group('web', [
			\App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            // \Illuminate\Session\Middleware\AuthenticateSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
		]);
		
		$middleware->group('api', [
			// 'throttle:60,1',
			'bindings',
		]);
		
		$middleware->alias([
			'auth' => \App\Http\Middleware\Authenticate::class,
			'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
			'bindings' => \Illuminate\Routing\Middleware\SubstituteBindings::class,
			'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
			'can' => \Illuminate\Auth\Middleware\Authorize::class,
			'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
			'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
			'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
			'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
			'verified.client' => App\Http\Middleware\VerifyEmailClient::class
		]);
		
		$middleware->priority([
			\Illuminate\Session\Middleware\StartSession::class,
			\Illuminate\View\Middleware\ShareErrorsFromSession::class,
			\App\Http\Middleware\Authenticate::class,
			\Illuminate\Session\Middleware\AuthenticateSession::class,
			\Illuminate\Routing\Middleware\SubstituteBindings::class,
			\Illuminate\Auth\Middleware\Authorize::class,
		]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->dontReportDuplicates();
        
        $exceptions->dontReport([
            \ErrorException::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
        ]);
    })->create();
