<?php

use App\Models\Setting;
use App\Support\KioskNetworkGuard;
use Illuminate\Http\Request;

function kioskRequestFrom(string $ip): Request
{
    return Request::create('/api/kiosk/bootstrap', 'GET', server: [
        'REMOTE_ADDR' => $ip,
    ]);
}

it('mengizinkan semua IP bila allowlist belum dikonfigurasi', function () {
    expect(app(KioskNetworkGuard::class)->allows(kioskRequestFrom('203.0.113.10')))->toBeTrue();
});

it('membatasi akses kiosk ke CIDR dan IP yang dikonfigurasi', function () {
    Setting::query()->updateOrCreate(
        ['section' => 'kiosk', 'key' => 'allowed_networks'],
        ['value' => "10.10.0.0/16\n192.168.1.5"],
    );

    $guard = app(KioskNetworkGuard::class);

    expect($guard->allows(kioskRequestFrom('10.10.3.4')))->toBeTrue()
        ->and($guard->allows(kioskRequestFrom('192.168.1.5')))->toBeTrue()
        ->and($guard->allows(kioskRequestFrom('203.0.113.10')))->toBeFalse();
});

it('memvalidasi format jaringan allowlist', function () {
    $guard = app(KioskNetworkGuard::class);

    expect($guard->isValidNetwork('10.0.0.0/8'))->toBeTrue()
        ->and($guard->isValidNetwork('192.168.1.5'))->toBeTrue()
        ->and($guard->isValidNetwork('10.0.0.0/33'))->toBeFalse()
        ->and($guard->isValidNetwork('bukan-ip'))->toBeFalse();
});
