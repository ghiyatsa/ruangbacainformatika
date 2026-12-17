<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | API /api/* hanya dipakai klien native (aplikasi kiosk desktop Rust),
    | bukan browser, sehingga tidak ada origin web yang perlu diizinkan.
    | Daftar origin kosong berarti response API tidak membawa header CORS
    | untuk origin asing; klien native tidak terpengaruh CORS sama sekali.
    |
    | Bila suatu saat ada frontend web terpisah yang memanggil API ini,
    | tambahkan origin-nya secara eksplisit di 'allowed_origins' - jangan
    | memakai '*'.
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
