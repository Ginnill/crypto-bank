<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'caas' => [
        'url' => env('CAAS_API_URL', "https://brasilbitcoin.com.br/caas/sandbox"),
        'api_key' => env('CAAS_API_KEY'),
        'account_document' => env('CAAS_ACCOUNT_DOCUMENT'),
        'webhook_secret' => env('CAAS_WEBHOOK_SECRET'),
    ],

    'sumsub' => [
        'token' => env('SUMSUB_APP_TOKEN'),
        'secret' => env('SUMSUB_SECRET'),
    ],

    'onz' => [
        'oauth_url' => env('ONZ_OAUTH_URL'),
        'pix_url' => env('ONZ_PIX_URL'),
        'cashout_oauth_url' => env('ONZ_CASHOUT_OAUTH_URL'),
        'cashout_url' => env('ONZ_CASHOUT_URL'),
        'webhook_url' => env('ONZ_WEBHOOK_URL'),
        'client_id' => env('ONZ_CLIENT_ID'),
        'client_secret' => env('ONZ_CLIENT_SECRET'),
        'pix_key' => env('ONZ_PIX_KEY'),
        'pix_trade' => env('ONZ_PIX_TRADE'),
        'contas_client_id' => env('ONZ_CONTAS_CLIENT_ID'),
        'contas_secret_id' => env('ONZ_CONTAS_SECRET_ID'),
    ]

];
