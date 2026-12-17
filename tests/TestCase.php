<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;

/**
 * @mixin BaseTestCase
 *
 * @method self actingAs(\Illuminate\Contracts\Auth\Authenticatable $user, string $driver = null)
 * @method self get(string $uri, array $headers = [])
 * @method self post(string $uri, array $data = [], array $headers = [])
 * @method self put(string $uri, array $data = [], array $headers = [])
 * @method self patch(string $uri, array $data = [], array $headers = [])
 * @method self delete(string $uri, array $data = [], array $headers = [])
 */
abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Test tidak boleh memanggil jaringan sungguhan. Saat internet mati,
        // request nyata dapat menggantung lama (connect timeout + retry) dan
        // membuat seluruh suite tampak hang tanpa output. Test yang memang
        // butuh respons HTTP wajib mendaftarkan Http::fake().
        Http::preventStrayRequests();
    }
}
