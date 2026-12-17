<?php

use App\Jobs\SyncSkripsiChunkToSimilarity;

it('tidak memanggil env() langsung dari bootstrap/app.php', function () {
    // env() di luar file config mengembalikan null saat config di-cache
    // (`php artisan optimize`), sehingga TRUSTED_PROXIES diam-diam diabaikan.
    $contents = file_get_contents(base_path('bootstrap/app.php'));

    // Cek pemanggilan sungguhan (env dengan argumen string), bukan kata di komentar.
    expect($contents)->not->toContain("env('");
});

it('mendefinisikan trusted_proxies melalui config/app.php', function () {
    expect(config()->has('app.trusted_proxies'))->toBeTrue();
});

it('mengatur retry_after queue lebih besar dari timeout job terpanjang', function () {
    $job = new SyncSkripsiChunkToSimilarity([1]);

    // Laravel: retry_after harus > timeout job, jika tidak job bisa
    // dieksekusi ganda oleh worker lain saat reservasi kedaluwarsa.
    expect((int) config('queue.connections.database.retry_after'))->toBeGreaterThan($job->timeout)
        ->and((int) config('queue.connections.redis.retry_after'))->toBeGreaterThan($job->timeout);
});

it('memakai nama env Turnstile yang konsisten di file contoh', function () {
    // config/services.php membaca TURNSTILE_SECRET_KEY (dengan fallback lama).
    // File contoh harus memakai nama kanonik yang sama agar CAPTCHA tidak
    // diam-diam nonaktif di produksi.
    foreach (['.env.example', '.env.production.example'] as $file) {
        $contents = file_get_contents(base_path($file));

        expect($contents)->toContain('TURNSTILE_SECRET_KEY=')
            ->and($contents)->not->toContain('TURNSTILE_SECRET=');
    }
});
