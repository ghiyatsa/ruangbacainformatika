<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Terapkan daftar proxy tepercaya dari config saat request berjalan.
 *
 * Mengapa bukan di bootstrap/app.php: closure konfigurasi middleware
 * dieksekusi saat kernel di-resolve, sebelum konfigurasi dimuat. Akibatnya
 * env('TRUSTED_PROXIES') selalu null di sana (dan makin tidak terbaca saat
 * config di-cache). Middleware ini berjalan setelah TrustProxies sehingga
 * hasilnya menimpa konfigurasi default dengan nilai dari config('app.trusted_proxies').
 */
class ConfigureTrustedProxies
{
    public const TRUSTED_HEADERS = Request::HEADER_X_FORWARDED_FOR
        | Request::HEADER_X_FORWARDED_HOST
        | Request::HEADER_X_FORWARDED_PORT
        | Request::HEADER_X_FORWARDED_PROTO
        | Request::HEADER_X_FORWARDED_PREFIX
        | Request::HEADER_X_FORWARDED_AWS_ELB;

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $configured = config('app.trusted_proxies');

        if (filled($configured)) {
            $proxies = strtolower((string) $configured) === '*'
                ? ['*']
                : array_map('trim', explode(',', (string) $configured));

            $request::setTrustedProxies($proxies, self::TRUSTED_HEADERS);
        }

        return $next($request);
    }
}
