<?php

return [

    'postmark' => ['token' => env('POSTMARK_TOKEN')],
    'ses'      => ['key' => env('AWS_ACCESS_KEY_ID'), 'secret' => env('AWS_SECRET_ACCESS_KEY'), 'region' => env('AWS_DEFAULT_REGION', 'us-east-1')],
    'resend'   => ['key' => env('RESEND_KEY')],
    'slack'    => ['notifications' => ['bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'), 'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL')]],

    // ── SAFEPAY ────────────────────────────────────────────────────────────
    // Register at https://getsafepay.com
    // Sandbox API: https://sandbox.api.getsafepay.com
    'safepay' => [
        'key'            => env('SAFEPAY_KEY',            'demo'),
        'secret'         => env('SAFEPAY_SECRET',         'demo'),
        'webhook_secret' => env('SAFEPAY_WEBHOOK_SECRET', null),
        'sandbox'        => env('SAFEPAY_SANDBOX',        true),
    ],

];
