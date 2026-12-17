<?php

use App\Http\Middleware\AddSecurityHeaders;
use App\Http\Middleware\ConfigureTrustedProxies;
use App\Http\Middleware\EnsureKioskDeviceTokenIsValid;
use App\Http\Middleware\EnsureKioskNetworkIsAllowed;
use App\Http\Middleware\EnsureKioskRequestIsIdempotent;
use App\Http\Middleware\EnsureProfileIsCompleted;
use App\Http\Middleware\EnsureUserIsMember;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Services\Auth\AuthenticationRedirector;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Hanya percayai proxy yang benar-benar ada (CDN/LB). Default aman:
        // tanpa TRUSTED_PROXIES, header X-Forwarded-For diabaikan sehingga
        // rate limit per-IP & log tidak bisa dipalsukan.
        //
        // Konfigurasi dilakukan di ConfigureTrustedProxies saat request
        // berjalan: closure ini dieksekusi sebelum config dimuat, sehingga
        // env()/config() tidak dapat diandalkan di sini.
        $middleware->append(ConfigureTrustedProxies::class);
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);
        $middleware->redirectUsersTo(function (Request $request): string {
            $user = $request->user();

            if ($user === null) {
                return route('home', absolute: false);
            }

            return app(AuthenticationRedirector::class)->pathFor($user);
        });

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddSecurityHeaders::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->alias([
            'profile.completed' => EnsureProfileIsCompleted::class,
            'member' => EnsureUserIsMember::class,
            'kiosk.network' => EnsureKioskNetworkIsAllowed::class,
            'kiosk.device' => EnsureKioskDeviceTokenIsValid::class,
            'kiosk.idempotent' => EnsureKioskRequestIsIdempotent::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $exception): bool {
            return $request->expectsJson() || $request->is('api/*');
        });
    })->create();
