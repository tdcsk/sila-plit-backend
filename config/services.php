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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // TODO: Вынести в settings
    'token' => [
        'lifetime'         => env('TOKEN_LIFETIME_DAYS', 30), // Дни жизни токена
        'refresh_lifetime' => env('REFRESH_TOKEN_LIFETIME_DAYS', 90) // Дни жизни refresh-токена
    ],

    // TODO: Вынести в settings
    'frontend' => [
        'url'               => env('FRONTEND_URL', 'http://localhost:3000'),
    ],

    'request_notifications' => [
        'emails' => explode(',', env('REQUEST_NOTIFICATION_EMAILS', '')),
    ],

    'order_notifications' => [
        'emails' => explode(',', env('ORDER_NOTIFICATION_EMAILS', '')),
    ],

    'telegram' => [
        'token' => env('TELEGRAM_BOT_TOKEN'),
        'chat_id' => env('TELEGRAM_CHAT_ID'),
        'topic_id' => env('TELEGRAM_TOPIC_ID'),
    ],
];
