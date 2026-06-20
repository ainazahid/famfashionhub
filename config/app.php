<?php
// ═══════════════════════════════════════════════════════════════
// config/app.php  — ADD ONE LINE ONLY
// ═══════════════════════════════════════════════════════════════
//
// Find the line:   'cipher' => 'AES-256-CBC',
// ADD BELOW IT:    'vendor_commission' => env('VENDOR_COMMISSION', 10),
//
// ═══════════════════════════════════════════════════════════════

return [
    'name'    => env('APP_NAME', 'Fam Fashion Hub'),
    'env'     => env('APP_ENV', 'production'),
    'debug'   => (bool) env('APP_DEBUG', false),
    'url'     => env('APP_URL', 'http://localhost'),
    'timezone'=> 'Asia/Karachi',
    'locale'  => 'en',
    'fallback_locale' => 'en',
    'faker_locale'    => 'en_US',
    'cipher'  => 'AES-256-CBC',
    'key'     => env('APP_KEY'),

    // ── ADD THIS LINE ──────────────────────────────────────────
    'vendor_commission' => env('VENDOR_COMMISSION', 10),
    // ──────────────────────────────────────────────────────────

    'maintenance' => ['driver' => 'file'],
    'providers' => \Illuminate\Support\ServiceProvider::defaultProviders()->merge([
        App\Providers\AppServiceProvider::class,
    ])->toArray(),
];
