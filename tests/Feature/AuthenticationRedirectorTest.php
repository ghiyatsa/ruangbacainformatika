<?php

use App\Models\User;
use App\Services\Auth\AuthenticationRedirector;

function redirectableMember(): User
{
    return User::factory()->member()->create([
        'whatsapp_verified_at' => now(),
        'profile_completed_at' => now(),
    ]);
}

it('hanya mengembalikan path untuk intended URL eksternal', function () {
    $user = redirectableMember();
    $redirector = app(AuthenticationRedirector::class);

    expect($redirector->destinationFor($user, 'https://evil.example/phish'))->toBe('/phish')
        ->and($redirector->destinationFor($user, '//evil.example/phish'))->toBe('/phish')
        ->and($redirector->destinationFor($user, '/books'))->toBe('/books');
});

it('menolak intended path yang dilarang atau di luar hak akses', function () {
    $user = redirectableMember();
    $redirector = app(AuthenticationRedirector::class);
    $default = route('dashboard', absolute: false);

    expect($redirector->destinationFor($user, '/login'))->toBe($default)
        ->and($redirector->destinationFor($user, '/admin'))->toBe($default)
        ->and($redirector->destinationFor($user, null))->toBe($default);
});
