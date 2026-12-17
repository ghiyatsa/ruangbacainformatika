<?php

use App\Http\Middleware\ConfigureTrustedProxies;
use Illuminate\Http\Request;

it('memakai X-Forwarded-For hanya bila proxy terdaftar di TRUSTED_PROXIES', function () {
    config(['app.trusted_proxies' => '10.0.0.1']);

    $request = Request::create('/up', server: [
        'REMOTE_ADDR' => '10.0.0.1',
        'HTTP_X_FORWARDED_FOR' => '203.0.113.7',
    ]);

    (new ConfigureTrustedProxies)->handle($request, fn (Request $request) => response('ok'));

    expect($request->ip())->toBe('203.0.113.7');
});

it('mengabaikan X-Forwarded-For dari proxy yang tidak terdaftar', function () {
    config(['app.trusted_proxies' => null]);

    $request = Request::create('/up', server: [
        'REMOTE_ADDR' => '10.0.0.1',
        'HTTP_X_FORWARDED_FOR' => '203.0.113.7',
    ]);

    $request::setTrustedProxies([], ConfigureTrustedProxies::TRUSTED_HEADERS);
    (new ConfigureTrustedProxies)->handle($request, fn (Request $request) => response('ok'));

    expect($request->ip())->toBe('10.0.0.1');
});
