<?php

declare(strict_types=1);

return [
    'recaptcha' => [
        // Default aktif di production. Set RECAPTCHA_ENABLED=false bila tidak dipakai.
        'enabled' => (bool) env('RECAPTCHA_ENABLED', env('APP_ENV') === 'production'),
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret_key' => env('RECAPTCHA_SECRET_KEY'),
        'min_score' => (float) env('RECAPTCHA_MIN_SCORE', 0.5),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        // false = hanya user yang sudah terdaftar yang bisa masuk dengan Google.
        'auto_register' => (bool) env('GOOGLE_AUTO_REGISTER', false),
    ],

    'pdf' => [
        'max_rows' => (int) env('DDD_PDF_MAX_ROWS', 500),
    ],
];
